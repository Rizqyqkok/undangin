@props(['active' => false])

@php
$classes = $active
    ? 'inline-flex min-h-[36px] items-center rounded-full bg-linen px-3.5 text-sm font-semibold text-ink transition'
    : 'inline-flex min-h-[36px] items-center rounded-full px-3.5 text-sm font-medium text-taupe transition hover:bg-linen/60 hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
