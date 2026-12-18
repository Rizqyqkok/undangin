<?php

namespace App\Support;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\Wish;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Renders an invitation with its template. The SAME code path is used for the public page,
 * the owner's live preview (iframe in the editor) and the catalog sample preview.
 */
class InvitationRenderer
{
    public const WISHES_PER_PAGE = 20;

    /** @param 'public'|'preview'|'sample' $mode */
    public function render(Invitation $inv, string $mode, ?Guest $guest = null): string
    {
        $inv->loadMissing(['template', 'plan']);
        if (! $inv->relationLoaded('media')) {
            $inv->exists ? $inv->load('media') : $inv->setRelation('media', new Collection);
        }

        return view('layouts.invitation', [
            'inv' => $inv,
            'ctx' => $this->context($inv, $mode, $guest),
        ])->render();
    }

    public function response(Invitation $inv, string $mode, ?Guest $guest = null): Response
    {
        $response = response($this->render($inv, $mode, $guest));
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');

        if ($mode === 'public') {
            // Cloudflare-friendly: short browser TTL, longer edge TTL, serve stale while revalidating.
            // The page carries no session cookie and no CSRF token so it is safe to cache at the edge.
            $response->headers->set('Cache-Control', 'public, max-age=60, s-maxage=300, stale-while-revalidate=600');
            $response->setEtag(sha1($response->getContent()));
            $response->isNotModified(request());
        } elseif ($mode === 'sample') {
            $response->headers->set('Cache-Control', app()->isLocal() ? 'no-cache, must-revalidate' : 'public, max-age=300, s-maxage=3600');
        } else {
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        return $response;
    }

    /** Build an unsaved invitation filled with the template's dummy data for catalog previews. */
    public function sample(Template $template): Invitation
    {
        $inv = new Invitation(['title' => $template->name, 'data' => $template->sample_data]);
        $inv->setRelation('template', $template);
        $inv->setRelation('plan', null);
        $inv->setRelation('media', new Collection);

        return $inv;
    }

    private function context(Invitation $inv, string $mode, ?Guest $guest): array
    {
        $public = $mode === 'public' && $inv->slug;
        $cover = $inv->coverMedia();
        $first = $inv->firstEvent();

        [$wishes, $hasMore] = $this->wishes($inv, $mode);

        $title = ($inv->isWedding() ? 'The Wedding of ' : '').$inv->displayTitle();
        $description = $first
            ? sprintf('%s%s. %s di %s.',
                $guest ? "Kepada Yth. {$guest->name}. " : '',
                $inv->isWedding() ? 'Kami mengundang Anda di hari bahagia kami' : 'Anda diundang',
                $first['start']->locale('id')->translatedFormat('l, d F Y'),
                $first['venue'] ?? '')
            : 'Undangan digital dari '.$inv->displayTitle().'.';

        $slugParams = ['slug' => $inv->slug];

        return [
            'mode' => $mode,
            'guest' => $guest,
            'wishes' => $wishes,
            'wishes_has_more' => $hasMore,
            'theme_css' => $this->themeCss($inv->template),
            'theme_color' => $this->themeColor($inv->template),
            'fonts_url' => $this->fontsUrl($inv->template),
            'preload_image' => $cover?->isReady() ? $cover->url() : null,
            'og' => [
                'title' => Str::limit($title, 90),
                'description' => Str::limit($description, 200),
                'image' => $cover?->isReady() ? $cover->url('og') : null,
                'url' => $public ? $inv->publicUrl($guest) : null,
            ],
            'urls' => [
                'rsvp' => $public ? route('invitation.rsvp', $slugParams) : '#rsvp',
                'wishes' => $public ? route('invitation.wishes.store', $slugParams) : '#wishes',
                'wishes_list' => $public ? route('invitation.wishes.index', $slugParams) : null,
                'respond' => $public ? route('invitation.respond', array_filter($slugParams + ['to' => $guest?->token])) : null,
                'ics' => $public ? route('invitation.ics', $slugParams + ['index' => '__INDEX__']) : null,
            ],
            'client' => [
                'mode' => $mode,
                'viewUrl' => $public ? route('invitation.view', $slugParams) : null,
                'guest' => $guest?->token,
            ],
        ];
    }

    private function wishes(Invitation $inv, string $mode): array
    {
        if ($mode === 'sample' || ! $inv->exists) {
            $now = now();

            return [collect([
                tap(new Wish(['name' => 'Anisa', 'message' => 'Selamat ya! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.']), fn ($w) => $w->created_at = $now->copy()->subMinutes(12)),
                tap(new Wish(['name' => 'Budi & keluarga', 'message' => 'Turut berbahagia, semoga lancar sampai hari H!']), fn ($w) => $w->created_at = $now->copy()->subHours(3)),
            ]), false];
        }

        $items = $inv->wishes()->where('is_visible', true)->latest()->limit(self::WISHES_PER_PAGE + 1)->get();

        return [$items->take(self::WISHES_PER_PAGE), $items->count() > self::WISHES_PER_PAGE];
    }

    public function themeCss(Template $template): string
    {
        $file = TemplateRegistry::basePath($template->component).DIRECTORY_SEPARATOR.'theme.css';
        if (! is_file($file)) {
            return '';
        }

        return Cache::rememberForever('theme-css:'.$template->component.':'.filemtime($file), function () use ($file) {
            // light minification
            $css = preg_replace('!/\*.*?\*/!s', '', file_get_contents($file));

            return trim(preg_replace('/\s+/', ' ', $css));
        });
    }

    private function themeColor(Template $template): string
    {
        return preg_match('/--bg:\s*(#[0-9a-fA-F]{3,8})/', $this->themeCss($template), $m) ? $m[1] : '#ffffff';
    }

    private function fontsUrl(Template $template): ?string
    {
        $file = TemplateRegistry::basePath($template->component).DIRECTORY_SEPARATOR.'manifest.json';
        $default = 'Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Great+Vibes&family=Cinzel:wght@400;600';

        if (! is_file($file)) {
            return "https://fonts.googleapis.com/css2?family={$default}&display=swap";
        }

        $fonts = Cache::rememberForever('theme-fonts:'.$template->component.':'.filemtime($file), function () use ($file, $default) {
            $manifest = json_decode((string) file_get_contents($file), true);

            return is_array($manifest) && ! empty($manifest['fonts']) ? (string) $manifest['fonts'] : $default;
        });

        return $fonts !== 'none' ? "https://fonts.googleapis.com/css2?family={$fonts}&display=swap" : null;
    }
}
