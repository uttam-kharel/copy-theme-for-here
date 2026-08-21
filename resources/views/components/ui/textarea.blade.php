@props(['label', 'name', 'error' => null, 'rows' => 4])

<div class="field">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => 'textarea']) }}>
{{ $value ?? '' }}</textarea>
    @if ($error)
        <p class="field__error">{{ $error }}</p>
    @endif
</div>
