<?php

namespace App\Services\Payment;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private readonly MidtransGateway $gateway) {}

    /** Returns [voucher|null, discount] or throws a validation error for the voucher field. */
    public function resolveVoucher(?string $code, Plan $plan): array
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '') {
            return [null, 0];
        }

        $voucher = Voucher::where('code', $code)->first();
        if (! $voucher) {
            throw ValidationException::withMessages(['voucherCode' => 'Kode voucher tidak ditemukan.']);
        }
        if ($reason = $voucher->unusableReason($plan)) {
            throw ValidationException::withMessages(['voucherCode' => $reason]);
        }

        return [$voucher, $voucher->discountFor($plan->price)];
    }

    /** Problems that prevent buying this plan for the invitation's current content. */
    public function planConflicts(Invitation $invitation, Plan $plan): array
    {
        $issues = [];
        if ($invitation->template->is_premium && ! $plan->feature('premium_templates')) {
            $issues[] = "Template {$invitation->template->name} hanya tersedia di paket Premium.";
        }
        $photos = $invitation->media()->where('collection', 'gallery')->count();
        if ($photos > $plan->feature('max_photos')) {
            $issues[] = "Galeri berisi {$photos} foto, paket {$plan->name} maksimal {$plan->feature('max_photos')}.";
        }
        $guests = $invitation->guests()->count();
        if ($guests > $plan->feature('max_guests')) {
            $issues[] = "Daftar tamu berisi {$guests} orang, paket {$plan->name} maksimal {$plan->feature('max_guests')}.";
        }

        return $issues;
    }

    public function createOrder(User $user, Invitation $invitation, Plan $plan, ?string $voucherCode): Order
    {
        if ($conflicts = $this->planConflicts($invitation, $plan)) {
            throw ValidationException::withMessages(['plan' => $conflicts]);
        }

        [$voucher, $discount] = $this->resolveVoucher($voucherCode, $plan);

        $order = DB::transaction(function () use ($user, $invitation, $plan, $voucher, $discount) {
            // Supersede older pending orders for the same invitation.
            $invitation->orders()->where('status', Order::STATUS_PENDING)->update(['status' => Order::STATUS_EXPIRED]);

            return Order::create([
                'number' => Order::generateNumber(),
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'plan_id' => $plan->id,
                'voucher_id' => $voucher?->id,
                'subtotal' => $plan->price,
                'discount' => $discount,
                'total' => $plan->price - $discount,
                'status' => Order::STATUS_PENDING,
                'expires_at' => now()->addDay(),
                'meta' => ['voucher_code' => $voucher?->code],
            ]);
        });

        $snap = $this->gateway->createTransaction($order);
        $order->update(['snap_token' => $snap['token'], 'snap_redirect_url' => $snap['redirect_url']]);

        return $order;
    }
}
