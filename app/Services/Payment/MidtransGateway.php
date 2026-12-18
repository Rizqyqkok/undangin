<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Thin Midtrans Snap client (no SDK needed).
 * When MIDTRANS_SIMULATOR=true (local only) no external call is made and the client is redirected to
 * a local simulator that sends correctly-signed notifications to the real webhook endpoint.
 */
class MidtransGateway
{
    public function __construct(
        private readonly string $serverKey,
        private readonly string $clientKey,
        private readonly bool $production,
        private readonly bool $simulator,
    ) {}

    public static function fromConfig(): self
    {
        $cfg = config('services.midtrans');

        return new self(
            (string) ($cfg['server_key'] ?? ''),
            (string) ($cfg['client_key'] ?? ''),
            (bool) ($cfg['is_production'] ?? false),
            (bool) ($cfg['simulator'] ?? false) && ! app()->isProduction(),
        );
    }

    public function usesSimulator(): bool
    {
        return $this->simulator;
    }

    public function clientKey(): string
    {
        return $this->clientKey;
    }

    public function snapJsUrl(): string
    {
        return $this->production
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function snapApiUrl(): string
    {
        return $this->production
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /** @return array{token: ?string, redirect_url: string} */
    public function createTransaction(Order $order): array
    {
        if ($this->simulator) {
            return ['token' => null, 'redirect_url' => route('payment.simulator', $order)];
        }

        if ($this->serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diatur.');
        }

        $order->loadMissing(['plan', 'user', 'invitation']);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->number,
                'gross_amount' => $order->total,
            ],
            'item_details' => array_values(array_filter([
                ['id' => $order->plan->slug, 'price' => $order->subtotal, 'quantity' => 1, 'name' => 'Paket '.$order->plan->name],
                $order->discount > 0 ? ['id' => 'voucher', 'price' => -$order->discount, 'quantity' => 1, 'name' => 'Diskon voucher'] : null,
            ])),
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone,
            ],
            // QRIS, virtual accounts and e-wallets
            'enabled_payments' => ['other_qris', 'gopay', 'shopeepay', 'bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel', 'other_va'],
            'expiry' => ['unit' => 'hours', 'duration' => 24],
            'callbacks' => ['finish' => route('orders.show', $order)],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post($this->snapApiUrl(), $payload);

        if (! $response->successful()) {
            throw new RuntimeException('Midtrans error: '.($response->json('error_messages.0') ?? $response->status()));
        }

        return ['token' => $response->json('token'), 'redirect_url' => $response->json('redirect_url')];
    }

    /** signature_key = SHA512(order_id + status_code + gross_amount + ServerKey) */
    public function signature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);
    }

    public function verifySignature(array $payload): bool
    {
        if ($this->serverKey === '' || empty($payload['signature_key'])) {
            return false;
        }

        $expected = $this->signature(
            (string) ($payload['order_id'] ?? ''),
            (string) ($payload['status_code'] ?? ''),
            (string) ($payload['gross_amount'] ?? ''),
        );

        return hash_equals($expected, (string) $payload['signature_key']);
    }
}
