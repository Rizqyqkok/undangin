@props(['inv'])
@php $src = $inv->sectionEnabled('music') ? $inv->mediaUrl($inv->d('music.media')) : null; @endphp
@if ($src)
    <audio x-ref="audio" src="{{ $src }}" preload="none" loop></audio>
    <button type="button" class="inv-music js-only" x-show="opened" x-cloak @click="toggleMusic()"
            :class="{ 'is-playing': playing }" :aria-label="playing ? 'Jeda musik' : 'Putar musik'" :aria-pressed="playing.toString()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>
    </button>
@endif
