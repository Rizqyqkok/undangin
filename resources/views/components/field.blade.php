@props(['label', 'model', 'type' => 'text', 'placeholder' => null, 'hint' => null, 'maxlength' => null, 'live' => false])
@php $id = 'f-'.str_replace(['.', '*'], '-', $model); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-stone-700">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" rows="3" @if ($live) wire:model.live.debounce.700ms="{{ $model }}" @else wire:model="{{ $model }}" @endif
                  placeholder="{{ $placeholder }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                  class="block w-full rounded-lg border-stone-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500 @error($model) border-red-400 @enderror"></textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" @if ($live) wire:model.live.debounce.700ms="{{ $model }}" @else wire:model="{{ $model }}" @endif
               placeholder="{{ $placeholder }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif
               {{ $attributes->except('class') }}
               class="block w-full rounded-lg border-stone-300 text-sm shadow-sm focus:border-rose-500 focus:ring-rose-500 @error($model) border-red-400 @enderror">
    @endif
    @if ($hint)
        <p class="mt-1 text-xs text-stone-500">{{ $hint }}</p>
    @endif
    @error($model)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
