@props(['variant' => 'info'])

<div {{ $attributes->merge(['class' => "alert alert--{$variant}"]) }} role="alert">
    <x-ui.icon
        :name="match ($variant) {
            'success' => 'check-circle',
            'error' => 'alert-circle',
            default => 'info',
        }"
        class="mt-0.5 h-5 w-5 shrink-0"
    />
    <div>{{ $slot }}</div>
</div>
