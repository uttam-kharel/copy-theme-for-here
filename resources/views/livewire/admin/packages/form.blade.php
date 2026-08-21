<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Package</h1>
            <p class="admin-page-header__subtitle">Create a health check-up package.</p>
        </div>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field sm:col-span-2">
                <label class="field__label" for="pkg-name">Package Name *</label>
                <input id="pkg-name" type="text" class="input" wire:model="form.name"
                    placeholder="e.g. Complete Health Check-up" />
                @error('form.name') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="pkg-desc">Description</label>
                <textarea id="pkg-desc" rows="2" class="textarea" wire:model="form.description"
                    placeholder="Brief description of the package..."></textarea>
            </div>

            <div class="field">
                <label class="field__label" for="pkg-price">Price (₹) *</label>
                <input id="pkg-price" type="number" step="0.01" class="input" wire:model="form.price" />
                @error('form.price') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="pkg-orig">Original Price (₹)</label>
                <input id="pkg-orig" type="number" step="0.01" class="input" wire:model="form.original_price"
                    placeholder="For showing discount" />
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="pkg-features">Features (one per line)</label>
                <textarea id="pkg-features" rows="6" class="textarea" wire:model="form.features_text"
                    placeholder="Complete Blood Count&#10;Lipid Profile&#10;Liver Function Test&#10;Kidney Function Test&#10;Thyroid Panel&#10;ECG&#10;Chest X-ray"></textarea>
                <p class="field__hint">Enter each test/feature on a separate line</p>
            </div>

            <div class="field">
                <label class="field__label" for="pkg-icon">Icon Name</label>
                <input id="pkg-icon" type="text" class="input" wire:model="form.icon"
                    placeholder="e.g. heart, stethoscope" />
            </div>

            <div class="field">
                <label class="field__label" for="pkg-order">Sort Order</label>
                <input id="pkg-order" type="number" class="input" wire:model="form.sort_order" />
            </div>

            <div class="field">
                <label class="field__label">Options</label>
                <div class="mt-1 space-y-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="checkbox" wire:model="form.is_popular" />
                        <span class="text-sm text-content-muted">Mark as popular</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="checkbox" wire:model="form.is_visible" />
                        <span class="text-sm text-content-muted">Show on website</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.packages.index') }}" class="btn btn--ghost" wire:navigate>Cancel</a>
            <button type="submit" class="btn btn--primary">
                <x-ui.icon name="save" class="h-4.5 w-4.5" />
                {{ $record->exists ?? false ? 'Update' : 'Create' }} Package
            </button>
        </div>
    </form>
</div>
