<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ? 'Edit' : 'New' }} Department</h1>
            <p class="admin-page-header__subtitle">Shown on the departments section and page.</p>
        </div>
        <a href="{{ route('admin.departments.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field__label" for="name">Name *</label>
                <input id="name" type="text" class="input" wire:model.blur="form.name" placeholder="Cardiology" />
                @error('form.name') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="slug">Slug *</label>
                <input id="slug" type="text" class="input" wire:model.blur="form.slug" placeholder="cardiology" />
                @error('form.slug') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="tagline">Tagline</label>
                <input id="tagline" type="text" class="input" wire:model="form.tagline"
                    placeholder="Heart care that never misses a beat" />
                @error('form.tagline') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="description">Description</label>
                <textarea id="description" rows="4" class="textarea" wire:model="form.description"></textarea>
                @error('form.description') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="icon">Icon</label>
                <select id="icon" class="select" wire:model.live="form.icon">
                    @foreach (['stethoscope', 'heart-pulse', 'brain', 'bone', 'baby', 'eye', 'microscope', 'ambulance', 'pill', 'activity', 'clipboard-check'] as $option)
                        <option value="{{ $option }}">{{ Str::headline($option) }}</option>
                    @endforeach
                </select>
                @error('form.icon') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-end pb-1">
                <input type="checkbox" id="is_visible" class="checkbox" wire:model="form.is_visible" />
                <label for="is_visible" class="ml-2.5 text-sm font-medium text-content-strong">Visible on website</label>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t border-line pt-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                <x-ui.icon :name="$form->icon" class="h-6 w-6" />
            </span>
            <span class="text-sm text-content-muted">Live icon preview</span>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Department</button>
        </div>
    </form>
</div>
