<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Applies a Midtrans HTTP notification to an order. Idempotent:
 *  - every (order, transaction_id, transaction_status, fraud_status) is logged once (unique key);
 *    repeated deliveries are acknowledged but not re-applied;
 *  - the order row is locked while transitioning;
 *  - a paid order never moves back to pending/failed/expired.
 */
class PaymentNotificationHandler
{
    public function __construct(
        private readonly MidtransGateway $gateway,
        private readonly OrderActivator $activator,
    ) {}

    /** @return array{status: int, result: string} */
    public function handle(array $payload): array
    {
        $orderNumber = (string) ($payload['order_id'] ?? '');
        $validSignature = $this->gateway->verifySignature($payload);

        $key = implode('|', [
            $orderNumber,
            $payload['transaction_id'] ?? '-',
            $payload['transaction_status'] ?? '-',
            $payload['fraud_status'] ?? '-',
        ]);

        if (! $validSignature) {
            Log::warning('Midtrans notification with invalid signature', ['order_id' => $orderNumber]);

            return ['status' => 403, 'result' => 'invalid_signature'];
        }

        try {
            return DB::transaction(function () use ($payload, $orderNumber, $key) {
                $log = Payment::create([
                    'order_number' => $orderNumber,
                    'transaction_id' => $payload['transaction_id'] ?? null,
                    'transaction_status' => (string) ($payload['transaction_status'] ?? 'unknown'),
                    'fraud_status' => $payload['fraud_status'] ?? null,
                    'status_code' => $payload['status_code'] ?? null,
                    'payment_type' => $payload['payment_type'] ?? null,
                    'gross_amount' => $payload['gross_amount'] ?? null,
                    'signature_valid' => true,
                    'payload' => $payload,
                    'idempotency_key' => hash('sha256', $key),
                ]);

                /** @var Order|null $order */
                $order = Order::where('number', $orderNumber)->lockForUpdate()->first();
                if (! $order) {
                    $log->update(['result' => 'unknown_order']);

                    return ['status' => 404, 'result' => 'unknown_order'];
                }
                $log->order()->associate($order);

                // Amount must match exactly what we asked for.
                if ((int) round((float) ($payload['gross_amount'] ?? 0)) !== $order->total) {
                    $log->update(['result' => 'amount_mismatch', 'order_id' => $order->id]);

                    return ['status' => 422, 'result' => 'amount_mismatch'];
                }

                $target = $this->mapStatus((string) $payload['transaction_status'], $payload['fraud_status'] ?? null);
                $result = $this->transition($order, $target, $payload);
                $log->update(['result' => $result, 'order_id' => $order->id]);

                return ['status' => 200, 'result' => $result];
            });
        } catch (UniqueConstraintViolationException) {
            return ['status' => 200, 'result' => 'duplicate'];
        }
    }

    private function mapStatus(string $status, ?string $fraud): ?string
    {
        return match ($status) {
            'capture' => $fraud === 'challenge' ? Order::STATUS_PENDING : ($fraud === 'deny' ? Order::STATUS_FAILED : Order::STATUS_PAID),
            'settlement' => Order::STATUS_PAID,
            'pending' => Order::STATUS_PENDING,
            'deny', 'cancel', 'failure' => Order::STATUS_FAILED,
            'expire' => Order::STATUS_EXPIRED,
            default => null,
        };
    }

    private function transition(Order $order, ?string $target, array $payload): string
    {
        if ($target === null) {
            return 'ignored';
        }
        if ($order->isPaid()) {
            return $target === Order::STATUS_PAID ? 'already_paid' : 'ignored_after_paid';
        }
        if ($order->status === $target) {
            return 'no_change';
        }

        $order->status = $target;
        $order->payment_type = $payload['payment_type'] ?? $order->payment_type;

        if ($target === Order::STATUS_PAID) {
            $order->paid_at = now();
            $order->save();
            $this->activator->activate($order);

            return 'paid';
        }

        $order->save();

        return $target;
    }
}
