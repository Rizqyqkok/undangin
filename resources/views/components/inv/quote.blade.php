@props(['inv'])
@if ($inv->sectionEnabled('quote') && $inv->d('quote.text'))
    <section class="inv-section inv-quote" data-animate="fade-up">
        <p>&ldquo;{{ $inv->d('quote.text') }}&rdquo;</p>
        @if ($inv->d('quote.source'))
            <cite>&mdash; {{ $inv->d('quote.source') }}</cite>
        @endif
    </section>
@endif
