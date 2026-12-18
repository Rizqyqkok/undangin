@props(['active' => false])

@php
$classes = $active
    ? 'flex min-h-[44px] w-full items-center rounded-xl bg-linen px-3.5 text-sm font-semibold text-ink transition'
    : 'flex min-h-[44px] w-full items-center rounded-xl px-3.5 text-sm font-medium text-taupe transition hover:bg-paper hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
