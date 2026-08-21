@props(['label', 'name', 'error' => null, 'hint' => null])

<div class="field">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'input']) }} />
    @if ($hint)
        <p class="field__hint">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="field__error">{{ $error }}</p>
    @endif
</div>
