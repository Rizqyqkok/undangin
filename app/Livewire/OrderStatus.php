<?php

namespace App\Livewire;

use App\Models\Order;
use App\Services\Payment\MidtransGateway;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class OrderStatus extends Component
{
    #[Locked]
    public Order $order;

    public function mount(Order $order): void
    {
        $this->authorize('view', $order);
        $this->order = $order;
    }

    public function refreshStatus(): void
    {
        $this->order->refresh();
    }

    public function render(MidtransGateway $gateway)
    {
        $this->order->loadMissing(['plan', 'invitation']);

        return view('livewire.order-status', ['gateway' => $gateway])->title('Order '.$this->order->number);
    }
}
