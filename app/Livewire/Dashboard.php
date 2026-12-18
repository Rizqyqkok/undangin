<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Undangan Saya')]
class Dashboard extends Component
{
    public function delete(string $id): void
    {
        $invitation = Invitation::findOrFail($id);
        $this->authorize('delete', $invitation);
        abort_if($invitation->isPublished(), 422, 'Batalkan publikasi terlebih dahulu.');
        $invitation->delete();
        $this->dispatch('toast', 'Undangan dihapus');
    }

    public function render()
    {
        $invitations = Auth::user()->invitations()
            ->with(['template', 'plan'])
            ->withCount([
                'guests',
                'wishes',
                'rsvps as rsvp_yes_count' => fn ($q) => $q->where('attendance', 'yes'),
                'rsvps',
            ])
            ->withSum(['rsvps as pax_total' => fn ($q) => $q->where('attendance', 'yes')], 'pax')
            ->addSelect(['latest_order_status' => Order::select('status')->whereColumn('invitation_id', 'invitations.id')->latest()->limit(1)])
            ->latest()
            ->get();

        return view('livewire.dashboard', ['invitations' => $invitations]);
    }
}
