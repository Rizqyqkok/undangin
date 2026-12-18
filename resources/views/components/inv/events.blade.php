@props(['inv', 'ctx', 'class' => ''])
@php
    $events = $inv->events();
    $labels = ['akad' => 'Akad Nikah', 'pemberkatan' => 'Pemberkatan', 'resepsi' => 'Resepsi', 'acara' => 'Acara'];
@endphp
@if ($events->isNotEmpty() && $inv->sectionEnabled('events'))
    <section id="events" class="inv-section {{ $class }}">
        <h2 class="inv-heading" data-animate="fade-up">Rangkaian Acara</h2>
        <p class="inv-sub" data-animate="fade-up">Merupakan suatu kehormatan apabila Bapak/Ibu/Saudara/i berkenan hadir.</p>
        @foreach ($events as $event)
            @php
                $gcal = 'https://calendar.google.com/calendar/render?'.http_build_query([
                    'action' => 'TEMPLATE',
                    'text' => ($event['name'] ?? 'Acara').' — '.$inv->displayTitle(),
                    'dates' => $event['start']->utc()->format('Ymd\THis\Z').'/'.$event['end']->utc()->format('Ymd\THis\Z'),
                    'details' => $inv->publicUrl() ?? '',
                    'location' => trim(($event['venue'] ?? '').', '.($event['address'] ?? ''), ', '),
                ]);
                $ics = $ctx['urls']['ics'] ? str_replace('__INDEX__', $event['index'], $ctx['urls']['ics']) : null;
            @endphp
            <article class="inv-card inv-event" data-animate="fade-up">
                <h3 class="inv-event__type">{{ $event['name'] ?? $labels[$event['type'] ?? 'acara'] }}</h3>
                <p class="inv-event__date">{{ $event['start']->locale('id')->translatedFormat('l, d F Y') }}</p>
                <p class="inv-event__time">
                    {{ $event['start']->format('H:i') }}@if (! empty($event['time_end'])) &ndash; {{ $event['end']->format('H:i') }}@else &ndash; selesai @endif
                    {{ $event['tz_label'] }}
                </p>
                <p class="inv-event__venue">{{ $event['venue'] ?? '' }}</p>
                @if (! empty($event['address']))
                    <p class="inv-event__addr">{{ $event['address'] }}</p>
                @endif
                <div class="inv-event__actions">
                    @if (! empty($event['map_url']))
                        <a class="inv-btn inv-btn--sm" href="{{ $event['map_url'] }}" target="_blank" rel="noopener nofollow">
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            Lihat Lokasi
                        </a>
                    @endif
                    <details class="inv-details">
                        <summary class="inv-btn inv-btn--sm inv-btn--ghost">
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                            Simpan ke Kalender
                        </summary>
                        <div class="inv-cal-menu">
                            <a href="{{ $gcal }}" target="_blank" rel="noopener nofollow">Google Calendar</a>
                            @if ($ics)
                                <a href="{{ $ics }}" download>Apple / Outlook (.ics)</a>
                            @endif
                        </div>
                    </details>
                </div>
            </article>
        @endforeach
    </section>
@endif
