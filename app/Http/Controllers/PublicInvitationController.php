<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use App\Support\InvitationRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class PublicInvitationController extends Controller
{
    public function __construct(private readonly InvitationRenderer $renderer) {}

    /** GET /{slug}?to={guest-token} — session-less and edge-cacheable. */
    public function show(Request $request, string $slug)
    {
        $inv = $this->find($slug);
        if ($inv instanceof Response) {
            return $inv;
        }

        return $this->renderer->response($inv, 'public', $this->guest($inv, $request->query('to')));
    }

    /** GET /{slug}/respond — no-JS fallback page with classic forms (session + CSRF). */
    public function respond(Request $request, string $slug)
    {
        $inv = $this->find($slug);
        if ($inv instanceof Response) {
            return $inv;
        }

        return response()->view('public.respond', [
            'inv' => $inv,
            'guest' => $this->guest($inv, $request->query('to')),
        ])->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function rsvp(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $inv = $this->findOrFail($slug);
        abort_unless($inv->sectionEnabled('rsvp'), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'attendance' => ['required', Rule::in(array_keys(Rsvp::ATTENDANCE))],
            'pax' => ['nullable', 'integer', 'min:1', 'max:5'],
            'note' => ['nullable', 'string', 'max:500'],
            'to' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'max:0'], // honeypot
        ]);

        $guest = $this->guest($inv, $data['to'] ?? null);
        $values = [
            'name' => strip_tags($data['name']),
            'attendance' => $data['attendance'],
            'pax' => $data['attendance'] === 'yes' ? (int) ($data['pax'] ?? 1) : 0,
            'note' => isset($data['note']) ? strip_tags($data['note']) : null,
            'ip_hash' => $this->ipHash($request),
        ];

        if ($guest) {
            $inv->rsvps()->updateOrCreate(['guest_id' => $guest->id], $values);
        } else {
            $inv->rsvps()->create($values);
        }

        $message = $data['attendance'] === 'yes'
            ? 'Terima kasih! Kehadiran Anda sudah kami catat.'
            : 'Terima kasih atas konfirmasinya.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : redirect()->route('invitation.respond', array_filter(['slug' => $slug, 'to' => $guest?->token]))->with('status', $message);
    }

    public function storeWish(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $inv = $this->findOrFail($slug);
        abort_unless($inv->sectionEnabled('wishes'), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:2', 'max:500'],
            'to' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'max:0'],
        ]);

        $guest = $this->guest($inv, $data['to'] ?? null);
        $wish = $inv->wishes()->create([
            'guest_id' => $guest?->id,
            'name' => strip_tags($data['name']),
            'message' => strip_tags($data['message']),
            'is_visible' => true,
            'ip_hash' => $this->ipHash($request),
        ]);

        $message = 'Terima kasih atas ucapan dan doanya!';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'wish' => $wish->toPublicArray()], 201)
            : redirect()->route('invitation.respond', array_filter(['slug' => $slug, 'to' => $guest?->token]))->with('status', $message);
    }

    /** GET /{slug}/wishes?page=n — JSON, briefly cacheable. */
    public function wishes(Request $request, string $slug): JsonResponse
    {
        $inv = $this->findOrFail($slug);
        $page = max(1, (int) $request->query('page', 1));
        $per = InvitationRenderer::WISHES_PER_PAGE;

        $items = $inv->wishes()->where('is_visible', true)->latest()
            ->skip(($page - 1) * $per)->take($per + 1)->get();

        return response()->json([
            'data' => $items->take($per)->map->toPublicArray()->values(),
            'has_more' => $items->count() > $per,
        ])->header('Cache-Control', 'public, max-age=15, s-maxage=30');
    }

    /** POST /{slug}/view — analytics beacon (works with edge caching). */
    public function view(Request $request, string $slug): Response
    {
        $inv = Invitation::where('slug', $slug)->where('status', Invitation::STATUS_PUBLISHED)->first();
        if ($inv) {
            $guest = $this->guest($inv, $request->input('to'));
            $key = 'view:'.$inv->id.':'.($guest?->id ?? $this->ipHash($request)).':'.now()->toDateString();
            if (Cache::add($key, 1, now()->endOfDay())) {
                $inv->increment('views_count');
            }
            if ($guest && ! $guest->opened_at) {
                $guest->forceFill(['opened_at' => now()])->save();
            }
        }

        return response()->noContent();
    }

    /** GET /{slug}/calendar/{index}.ics */
    public function ics(string $slug, int $index): Response
    {
        $inv = $this->findOrFail($slug);
        $event = $inv->events()->firstWhere('index', $index);
        abort_unless($event, 404);

        $esc = fn (?string $s) => addcslashes(str_replace(["\r\n", "\n"], '\\n', (string) $s), ',;\\');
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//'.config('app.name').'//Invitation//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$inv->id.'-'.$index.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$event['start']->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$event['end']->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$esc(($event['name'] ?? 'Acara').' — '.$inv->displayTitle()),
            'LOCATION:'.$esc(trim(($event['venue'] ?? '').', '.($event['address'] ?? ''), ', ')),
            'DESCRIPTION:'.$esc($inv->publicUrl()),
            'URL:'.$inv->publicUrl(),
            'BEGIN:VALARM',
            'TRIGGER:-P1D',
            'ACTION:DISPLAY',
            'DESCRIPTION:'.$esc($event['name'] ?? 'Acara'),
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$inv->slug.'-'.$index.'.ics"',
            'Cache-Control' => 'public, max-age=300',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    // ------------------------------------------------------------------------------------

    private function find(string $slug): Invitation|Response
    {
        $inv = Invitation::with(['template', 'plan', 'media'])->where('slug', $slug)->first();

        if (! $inv) {
            return $this->unavailable('Undangan tidak ditemukan.', 404);
        }
        if ($inv->isTakenDown()) {
            return $this->unavailable('Undangan ini tidak lagi tersedia.', 410);
        }
        if (! $inv->isPublished()) {
            return $this->unavailable('Undangan ini belum dipublikasikan.', 404);
        }
        if (! $inv->hasActivePlan()) {
            return $this->unavailable('Masa aktif undangan ini telah berakhir.', 410);
        }

        return $inv;
    }

    private function findOrFail(string $slug): Invitation
    {
        $inv = $this->find($slug);
        abort_if($inv instanceof Response, 404);

        return $inv;
    }

    private function unavailable(string $message, int $status): Response
    {
        return response()->view('public.unavailable', ['message' => $message], $status)
            ->header('Cache-Control', 'public, max-age=30, s-maxage=60')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function guest(Invitation $inv, ?string $token): ?Guest
    {
        if (! $token || ! preg_match('/^[A-Za-z0-9]{10,32}$/', $token)) {
            return null;
        }

        return $inv->guests()->where('token', $token)->first();
    }

    private function ipHash(Request $request): string
    {
        return hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
    }
}
