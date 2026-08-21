@props(['label', 'checked' => false])

<label {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center gap-2.5 select-none']) }}>
    <input type="checkbox" {{ checked($checked) }} {{ $attributes->only('wire:model')->merge(['class' => 'checkbox']) }} />
    <span class="text-sm font-medium text-content-strong">{{ $label }}</span>
</label>
