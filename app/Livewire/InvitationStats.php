<?php

namespace App\Livewire;

use App\Models\Invitation;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class InvitationStats extends Component
{
    use WithPagination;

    #[Locked]
    public Invitation $invitation;

    #[Url(as: 'ucapan')]
    public string $wishFilter = 'all'; // all | visible | hidden

    public function mount(Invitation $invitation): void
    {
        $this->authorize('manage', $invitation);
        $this->invitation = $invitation->load('template', 'plan');
    }

    public function toggleWish(string $id): void
    {
        $wish = $this->invitation->wishes()->findOrFail($id);
        $this->authorize('update', $wish);
        $wish->update(['is_visible' => ! $wish->is_visible]);
        $this->dispatch('toast', $wish->is_visible ? 'Ucapan ditampilkan' : 'Ucapan disembunyikan');
    }

    public function deleteWish(string $id): void
    {
        $wish = $this->invitation->wishes()->findOrFail($id);
        $this->authorize('delete', $wish);
        $wish->delete();
        $this->dispatch('toast', 'Ucapan dihapus');
    }

    public function updatingWishFilter(): void
    {
        $this->resetPage('wishesPage');
    }

    public function render()
    {
        $inv = $this->invitation;
        $rsvp = $inv->rsvps()->selectRaw('attendance, count(*) as c, sum(pax) as pax')->groupBy('attendance')->get()->keyBy('attendance');

        return view('livewire.invitation-stats', [
            'stats' => [
                'views' => $inv->fresh()->views_count,
                'guests' => $inv->guests()->count(),
                'opened' => $inv->guests()->whereNotNull('opened_at')->count(),
                'sent' => $inv->guests()->whereNotNull('sent_at')->count(),
                'yes' => (int) ($rsvp['yes']->c ?? 0),
                'no' => (int) ($rsvp['no']->c ?? 0),
                'maybe' => (int) ($rsvp['maybe']->c ?? 0),
                'pax' => (int) ($rsvp['yes']->pax ?? 0),
                'wishes' => $inv->wishes()->count(),
            ],
            'rsvps' => $inv->rsvps()->with('guest')->latest('updated_at')->paginate(10, pageName: 'rsvpPage'),
            'wishes' => $inv->wishes()
                ->when($this->wishFilter === 'visible', fn ($q) => $q->where('is_visible', true))
                ->when($this->wishFilter === 'hidden', fn ($q) => $q->where('is_visible', false))
                ->latest()->paginate(10, pageName: 'wishesPage'),
        ])->title('Statistik · '.$inv->displayTitle());
    }
}
