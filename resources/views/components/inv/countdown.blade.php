@props(['inv', 'class' => ''])
@php $first = $inv->firstEvent(); @endphp
@if ($first && $inv->sectionEnabled('countdown'))
    <section class="inv-section {{ $class }}" data-animate="fade-up">
        <h2 class="inv-heading">Menuju Hari Bahagia</h2>
        <p class="inv-sub">{{ $first['start']->locale('id')->translatedFormat('l, d F Y') }} &middot; {{ $first['start']->format('H:i') }} {{ $first['tz_label'] }}</p>
        <div class="inv-countdown js-only" x-data="countdown('{{ $first['start']->toIso8601String() }}')" role="timer" aria-live="off">
            <div><b x-text="d">0</b><span>Hari</span></div>
            <div><b x-text="h">0</b><span>Jam</span></div>
            <div><b x-text="m">0</b><span>Menit</span></div>
            <div><b x-text="s">0</b><span>Detik</span></div>
        </div>
    </section>
@endif
