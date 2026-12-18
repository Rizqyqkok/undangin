<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Voucher;

/** Activates the purchased plan on the invitation once an order is paid. Safe to call twice. */
class OrderActivator
{
    public function activate(Order $order): void
    {
        if ($order->activated_at !== null || ! $order->isPaid()) {
            return;
        }

        $order->loadMissing(['plan', 'invitation']);
        $invitation = $order->invitation;
        $plan = $order->plan;

        // Extend from the later of now / current expiry (so renewals stack).
        $base = $invitation->active_until && $invitation->active_until->isFuture() ? $invitation->active_until : now();

        $invitation->plan_id = $plan->id;
        $invitation->active_until = $base->copy()->addDays($plan->duration_days);
        $invitation->save();

        if ($order->voucher_id) {
            Voucher::whereKey($order->voucher_id)->increment('used_count');
        }

        $order->activated_at = now();
        $order->save();
    }
}
