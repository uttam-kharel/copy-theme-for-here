@props(['icon' => 'inbox', 'title', 'description' => null])

<div class="flex flex-col items-center justify-center gap-3 px-6 py-16 text-center">
    <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-surface-muted text-content-muted">
        <x-ui.icon :name="$icon" class="h-7 w-7" />
    </span>
    <p class="font-semibold text-content-strong">{{ $title }}</p>
    @if ($description)
        <p class="max-w-sm text-sm text-content-muted">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
