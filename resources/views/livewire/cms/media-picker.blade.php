<div>
<div class="field">
    <span class="field__label">{{ $label }}</span>

    <div class="image-picker">
        @if ($value)
            <img src="{{ $value }}" alt="" class="image-picker__thumb" />
        @else
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-surface-muted text-content-muted">
                <x-ui.icon name="image" class="h-6 w-6" />
            </span>
        @endif

        <div class="flex flex-1 flex-wrap items-center gap-2">
            <button type="button" wire:click="$dispatch('media-picker-open-{{ $settingKey }}')" class="btn btn--outline btn--sm">
                <x-ui.icon name="upload" class="h-4 w-4" />
                Choose / Upload
            </button>
            @if ($value)
                <button type="button" wire:click="clearValue" class="btn btn--ghost btn--sm !text-red-600">
                    Remove
                </button>
            @endif
        </div>
    </div>
</div>

<x-ui.modal name="media-picker-{{ $settingKey }}" max-width="52rem">
    <header class="modal-panel__header">
        <h3 class="modal-panel__title">Select {{ strtolower($label) }}</h3>
        <button type="button" wire:click="$set('open', false)" class="btn btn--ghost btn--icon" aria-label="Close">
            <x-ui.icon name="x" class="h-4 w-4" />
        </button>
    </header>

    <div class="modal-panel__body">
        <div class="mb-4 rounded-xl border border-dashed border-line-strong p-4 text-center">
            <input type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml"
                class="file-input" wire:model="upload" />
            @error('upload') <p class="field__error">{{ $message }}</p> @enderror
            <p class="field__hint mt-1">…or upload a new image (JPG, PNG, WebP, SVG · max 4 MB)</p>
        </div>

        @if ($items->isEmpty())
            <p class="py-8 text-center text-sm text-content-muted">Library is empty — upload an image above.</p>
        @else
            <div class="media-grid">
                @foreach ($items as $item)
                    <button type="button" wire:click="$dispatch('media-picked', { url: '{{ $item->url() }}' })"
                        class="media-tile {{ $item->url() === $value ? 'is-selected' : '' }}" wire:key="pick-{{ $item->id }}">
                        <img src="{{ $item->url() }}" alt="{{ $item->name }}" loading="lazy" />
                        <span class="media-tile__check"><x-ui.icon name="check" class="h-3.5 w-3.5" /></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</x-ui.modal>
</div>
