@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft']) }}>
    {{ $value ?? $slot }}
</label>
