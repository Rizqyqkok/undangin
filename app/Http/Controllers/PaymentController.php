<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\MidtransGateway;
use App\Services\Payment\PaymentNotificationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    /** POST /webhooks/midtrans — CSRF-exempt, signature verified, idempotent. */
    public function webhook(Request $request, PaymentNotificationHandler $handler): JsonResponse
    {
        $payload = $request->json()->all() ?: $request->all();
        $result = $handler->handle($payload);

        return response()->json(['result' => $result['result']], $result['status']);
    }

    /**
     * GET /payment/simulator/{order} — LOCAL ONLY stand-in for the Snap popup when no sandbox keys
     * are configured. It builds Midtrans-shaped notifications signed with the configured server key;
     * the browser then POSTs them to the real webhook endpoint (so the full verification path runs).
     */
    public function simulator(Order $order, MidtransGateway $gateway)
    {
        abort_unless($gateway->usesSimulator(), 404);
        Gate::authorize('view', $order);

        $make = function (string $status, string $code, string $type, ?string $fraud = null) use ($order, $gateway) {
            $gross = number_format($order->total, 2, '.', '');
            $payload = [
                'transaction_time' => now()->format('Y-m-d H:i:s'),
                'transaction_status' => $status,
                'transaction_id' => 'sim-'.substr(hash('sha256', $order->id.$type), 0, 24),
                'status_message' => 'midtrans payment notification',
                'status_code' => $code,
                'payment_type' => $type,
                'order_id' => $order->number,
                'merchant_id' => 'G000000000',
                'gross_amount' => $gross,
                'fraud_status' => $fraud ?? 'accept',
                'currency' => 'IDR',
            ];
            $payload['signature_key'] = $gateway->signature($order->number, $code, $gross);

            return $payload;
        };

        return view('payment.simulator', [
            'order' => $order->load('plan'),
            'scenarios' => [
                'qris' => ['label' => 'QRIS', 'pending' => $make('pending', '201', 'qris'), 'success' => $make('settlement', '200', 'qris')],
                'bca_va' => ['label' => 'BCA Virtual Account', 'pending' => $make('pending', '201', 'bank_transfer'), 'success' => $make('settlement', '200', 'bank_transfer')],
                'gopay' => ['label' => 'GoPay / e-wallet', 'pending' => $make('pending', '201', 'gopay'), 'success' => $make('settlement', '200', 'gopay')],
            ],
            'failure' => $make('deny', '202', 'qris', 'deny'),
            'expire' => $make('expire', '407', 'qris'),
        ]);
    }
}
