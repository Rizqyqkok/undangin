<?php

namespace App\Support;

use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;

class InvitationFactory
{
    public function create(User $user, Template $template): Invitation
    {
        $sample = $template->sample_data ?? [];
        $type = $sample['type'] ?? 'wedding';

        $data = [
            'type' => $type,
            'couple' => ['order' => 'groom_first', 'groom' => [], 'bride' => []],
            'host' => [],
            'parents' => ['groom' => [], 'bride' => []],
            'quote' => $sample['quote'] ?? [],
            'events' => $type === 'wedding'
                ? [
                    self::blankEvent('akad', 'Akad Nikah'),
                    self::blankEvent('resepsi', 'Resepsi'),
                ]
                : [self::blankEvent('acara', 'Acara')],
            'envelope' => ['accounts' => []],
            'music' => [],
            'sections' => collect($template->schema['sections'] ?? [])->map(fn ($s, $k) => $sample['sections'][$k] ?? ($s['default'] ?? true))->all(),
        ];

        $invitation = new Invitation([
            'template_id' => $template->id,
            'title' => $type === 'wedding' ? 'Undangan Pernikahan' : 'Undangan Acara',
            'data' => $data,
        ]);
        $invitation->user()->associate($user);
        $invitation->status = Invitation::STATUS_DRAFT;
        $invitation->save();

        return $invitation;
    }

    public static function blankEvent(string $type = 'acara', string $name = 'Acara'): array
    {
        return [
            'type' => $type, 'name' => $name, 'date' => null, 'time_start' => null, 'time_end' => null,
            'timezone' => 'WIB', 'venue' => null, 'address' => null, 'map_url' => null,
        ];
    }
}
