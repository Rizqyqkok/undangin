<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Models\Plan;
use App\Services\Payment\CheckoutService;
use App\Services\Payment\MidtransGateway;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class Checkout extends Component
{
    #[Locked]
    public Invitation $invitation;

    public string $planSlug = '';

    public string $voucherCode = '';

    public ?array $appliedVoucher = null;

    public function mount(Invitation $invitation): void
    {
        $this->authorize('pay', $invitation);
        $this->invitation = $invitation->load('template', 'plan');
        $this->planSlug = $invitation->template->is_premium
            ? (Plan::where('is_active', true)->orderByDesc('price')->value('slug') ?? '')
            : (Plan::where('is_active', true)->orderBy('sort')->value('slug') ?? '');
    }

    public function selectPlan(string $slug): void
    {
        $this->planSlug = $slug;
        if ($this->appliedVoucher) {
            $this->applyVoucher(app(CheckoutService::class));
        }
    }

    public function applyVoucher(CheckoutService $checkout): void
    {
        $this->resetErrorBag('voucherCode');
        $this->appliedVoucher = null;
        $plan = $this->plan();
        if (! $plan || trim($this->voucherCode) === '') {
            return;
        }
        try {
            [$voucher, $discount] = $checkout->resolveVoucher($this->voucherCode, $plan);
            $this->appliedVoucher = ['code' => $voucher->code, 'discount' => $discount];
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());
        }
    }

    public function removeVoucher(): void
    {
        $this->voucherCode = '';
        $this->appliedVoucher = null;
    }

    public function pay(CheckoutService $checkout, MidtransGateway $gateway)
    {
        $this->authorize('pay', $this->invitation);
        $plan = $this->plan();
        if (! $plan) {
            $this->addError('plan', 'Pilih paket terlebih dahulu.');

            return null;
        }

        try {
            $order = $checkout->createOrder(Auth::user(), $this->invitation, $plan, $this->appliedVoucher['code'] ?? null);
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());

            return null;
        } catch (\Throwable $e) {
            Log::error('Checkout failed', ['error' => $e->getMessage()]);
            $this->addError('plan', 'Gagal membuat transaksi: '.$e->getMessage());

            return null;
        }

        if ($order->snap_token) {
            // Open Snap popup in the browser; the order page handles the result.
            $this->dispatch('snap-pay', token: $order->snap_token, orderUrl: route('orders.show', $order));

            return null;
        }

        return $this->redirect($order->snap_redirect_url);
    }

    private function plan(): ?Plan
    {
        return Plan::where('slug', $this->planSlug)->where('is_active', true)->first();
    }

    public function render(CheckoutService $checkout, MidtransGateway $gateway)
    {
        $plans = Plan::where('is_active', true)->orderBy('sort')->get();
        $plan = $plans->firstWhere('slug', $this->planSlug);

        return view('livewire.checkout', [
            'plans' => $plans,
            'plan' => $plan,
            'conflicts' => $plan ? $checkout->planConflicts($this->invitation, $plan) : [],
            'discount' => $this->appliedVoucher['discount'] ?? 0,
            'orders' => $this->invitation->orders()->with('plan')->latest()->limit(10)->get(),
            'gateway' => $gateway,
        ])->title('Pembayaran · '.$this->invitation->displayTitle());
    }
}
