@props(['inv', 'ctx'])
{{-- Template: Minimalis — clean monochrome editorial layout. Works well for weddings and other events. --}}
<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Save the date' : 'You are invited' }}">
    <span class="mn-frame" aria-hidden="true"></span>
    <span class="mn-line mn-line--t" aria-hidden="true" data-line></span>
    <span class="mn-line mn-line--b" aria-hidden="true" data-line></span>
</x-inv.cover>

<main id="main" tabindex="-1" class="mn-main">
    <x-inv.quote :inv="$inv" />
    <x-inv.couple :inv="$inv" class="inv-section--alt" />
    <x-inv.events :inv="$inv" :ctx="$ctx" />
    <x-inv.countdown :inv="$inv" class="inv-section--alt" />
    <x-inv.gallery :inv="$inv" />
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
