@props(['label', 'name', 'options' => [], 'selected' => null, 'error' => null, 'placeholder' => null])

<div class="field">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'select']) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @if ($error)
        <p class="field__error">{{ $error }}</p>
    @endif
</div>
