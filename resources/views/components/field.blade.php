@props(['label', 'model', 'type' => 'text', 'placeholder' => null, 'hint' => null, 'maxlength' => null, 'live' => false])
@php $id = 'f-'.str_replace(['.', '*'], '-', $model); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" rows="3" @if ($live) wire:model.live.debounce.700ms="{{ $model }}" @else wire:model="{{ $model }}" @endif
                  placeholder="{{ $placeholder }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                  class="input-atelier !min-h-[92px] @error($model) !border-red-400 !ring-red-400 @enderror"></textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" @if ($live) wire:model.live.debounce.700ms="{{ $model }}" @else wire:model="{{ $model }}" @endif
               placeholder="{{ $placeholder }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif
               {{ $attributes->except('class') }}
               class="input-atelier @error($model) !border-red-400 !ring-red-400 @enderror">
    @endif
    @if ($hint)
        <p class="mt-1 text-xs text-taupe">{{ $hint }}</p>
    @endif
    @error($model)
        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
