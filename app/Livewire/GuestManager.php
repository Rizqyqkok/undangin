<?php

namespace App\Livewire;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class GuestManager extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public Invitation $invitation;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $categoryFilter = '';

    // add / edit form
    public ?string $editingId = null;

    public string $name = '';

    public string $phone = '';

    public string $category = '';

    public $csv;

    public array $importReport = [];

    public string $waMessage = '';

    public array $selected = [];

    public function mount(Invitation $invitation): void
    {
        $this->authorize('manage', $invitation);
        $this->invitation = $invitation->load('template', 'plan');
        $this->waMessage = $invitation->waMessageTemplate();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    protected function maxGuests(): int
    {
        return (int) $this->invitation->feature('max_guests');
    }

    public function saveGuest(): void
    {
        $this->authorize('update', $this->invitation);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s().]{6,30}$/'],
            'category' => ['nullable', 'string', 'max:40'],
        ], [], ['name' => 'nama', 'phone' => 'nomor WhatsApp', 'category' => 'kategori']);

        $attrs = [
            'name' => trim($data['name']),
            'phone' => Guest::normalizePhone($data['phone'] ?? null),
            'category' => trim((string) ($data['category'] ?? '')) ?: null,
        ];

        if ($this->editingId) {
            $guest = $this->invitation->guests()->findOrFail($this->editingId);
            $guest->update($attrs);
            $this->dispatch('toast', 'Tamu diperbarui');
        } else {
            if ($this->invitation->guests()->count() >= $this->maxGuests()) {
                $this->addError('name', "Batas {$this->maxGuests()} tamu untuk paket ini tercapai.");

                return;
            }
            $this->invitation->guests()->create($attrs);
            $this->dispatch('toast', 'Tamu ditambahkan');
        }

        $this->reset('name', 'phone', 'editingId');
    }

    public function edit(string $id): void
    {
        $guest = $this->invitation->guests()->findOrFail($id);
        $this->editingId = $guest->id;
        $this->name = $guest->name;
        $this->phone = (string) $guest->phone;
        $this->category = (string) $guest->category;
    }

    public function cancelEdit(): void
    {
        $this->reset('name', 'phone', 'category', 'editingId');
        $this->resetErrorBag();
    }

    public function delete(string $id): void
    {
        $this->authorize('update', $this->invitation);
        $this->invitation->guests()->whereKey($id)->delete();
        $this->selected = array_values(array_diff($this->selected, [$id]));
    }

    public function deleteSelected(): void
    {
        $this->authorize('update', $this->invitation);
        $count = $this->invitation->guests()->whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->dispatch('toast', "{$count} tamu dihapus");
    }

    public function markSent(string $id): void
    {
        $this->invitation->guests()->whereKey($id)->update(['sent_at' => now()]);
    }

    public function saveWaMessage(): void
    {
        $this->authorize('update', $this->invitation);
        $this->validate(['waMessage' => ['required', 'string', 'max:1500']], [], ['waMessage' => 'template pesan']);
        if (! str_contains($this->waMessage, '{link}')) {
            $this->addError('waMessage', 'Template pesan wajib memuat {link}.');

            return;
        }
        $settings = $this->invitation->settings ?? [];
        $settings['wa_message'] = $this->waMessage;
        $this->invitation->settings = $settings;
        $this->invitation->save();
        $this->dispatch('toast', 'Template pesan disimpan');
    }

    public function resetWaMessage(): void
    {
        $this->waMessage = Invitation::DEFAULT_WA_MESSAGE;
        $this->saveWaMessage();
    }

    /** Called from Alpine: returns "Name — link" lines for the selected (or all filtered) guests. */
    public function bulkLinks(bool $withMessage = false): string
    {
        if (! $this->invitation->slug) {
            return '';
        }
        $query = $this->filteredQuery();
        if ($this->selected) {
            $query->whereIn('id', $this->selected);
        }

        return $query->limit(2000)->get()->map(function (Guest $g) use ($withMessage) {
            $link = $this->invitation->publicUrl($g);

            return $withMessage ? $g->personalizedMessage($this->waMessage, $link)."\n\n-----\n" : "{$g->name}: {$link}";
        })->implode("\n");
    }

    public function import(): void
    {
        $this->authorize('update', $this->invitation);
        $this->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'mimetypes:text/csv,text/plain,application/csv,application/vnd.ms-excel', 'max:1024'],
        ], [], ['csv' => 'file CSV']);

        $handle = fopen($this->csv->getRealPath(), 'r');
        $first = fgets($handle);
        $delimiter = substr_count((string) $first, ';') > substr_count((string) $first, ',') ? ';' : ',';
        rewind($handle);

        $header = null;
        $map = ['name' => 0, 'phone' => 1, 'category' => 2];
        $imported = 0;
        $skipped = 0;
        $limitHit = false;
        $existing = $this->invitation->guests()->get(['name', 'phone'])
            ->map(fn ($g) => mb_strtolower($g->name).'|'.$g->phone)->flip();
        $remaining = $this->maxGuests() - $this->invitation->guests()->count();
        $rows = [];
        $line = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false && $line < 5000) {
            $line++;
            $row = array_map(fn ($v) => trim((string) $v, " \t\n\r\0\x0B\xEF\xBB\xBF"), $row);
            if ($line === 1) {
                $lower = array_map('mb_strtolower', $row);
                $found = false;
                foreach (['name' => ['nama', 'name', 'nama tamu'], 'phone' => ['telepon', 'phone', 'hp', 'wa', 'whatsapp', 'no hp', 'nomor'], 'category' => ['kategori', 'category', 'grup', 'group']] as $key => $aliases) {
                    foreach ($aliases as $alias) {
                        if (($idx = array_search($alias, $lower, true)) !== false) {
                            $map[$key] = $idx;
                            $found = true;
                            break;
                        }
                    }
                }
                if ($found) {
                    continue; // header row
                }
            }

            $name = mb_substr($row[$map['name']] ?? '', 0, 120);
            if ($name === '') {
                $skipped++;
                continue;
            }
            $phone = Guest::normalizePhone($row[$map['phone']] ?? null);
            $key = mb_strtolower($name).'|'.$phone;
            if (isset($existing[$key])) {
                $skipped++;
                continue;
            }
            if ($imported >= $remaining) {
                $limitHit = true;
                break;
            }
            $existing[$key] = true;
            $rows[] = [
                'name' => strip_tags($name),
                'phone' => $phone,
                'category' => mb_substr(strip_tags($row[$map['category']] ?? ''), 0, 40) ?: null,
            ];
            $imported++;
        }
        fclose($handle);

        foreach (array_chunk($rows, 200) as $chunk) {
            foreach ($chunk as $attrs) {
                $this->invitation->guests()->create($attrs);
            }
        }

        $this->csv = null;
        $this->importReport = compact('imported', 'skipped', 'limitHit');
        $this->dispatch('toast', "{$imported} tamu diimpor");
    }

    private function filteredQuery()
    {
        return $this->invitation->guests()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$this->search.'%')->orWhere('phone', 'like', '%'.$this->search.'%')))
            ->when($this->categoryFilter !== '', fn ($q) => $q->where('category', $this->categoryFilter))
            ->orderBy('name');
    }

    public function render()
    {
        $guests = $this->filteredQuery()->with('rsvp')->paginate(25);

        return view('livewire.guest-manager', [
            'guests' => $guests,
            'total' => $this->invitation->guests()->count(),
            'categories' => $this->invitation->guests()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'max' => $this->maxGuests(),
        ])->title('Tamu · '.$this->invitation->displayTitle());
    }
}
