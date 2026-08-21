<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'Add' }} Testimonial</h1>
            <p class="admin-page-header__subtitle">A short patient story with a star rating.</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field__label" for="patient_name">Patient Name *</label>
                <input id="patient_name" type="text" class="input" wire:model.blur="form.patient_name"
                    placeholder="Ramesh Chandra" />
                @error('form.patient_name') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="location">Location</label>
                <input id="location" type="text" class="input" wire:model="form.location" placeholder="New Delhi" />
                @error('form.location') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="rating">Rating *</label>
                <select id="rating" class="select" wire:model="form.rating">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}">{{ str_repeat('★ ', $i) }} ({{ $i }})</option>
                    @endfor
                </select>
                @error('form.rating') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-end pb-1.5">
                <input type="checkbox" id="is_visible" class="checkbox" wire:model="form.is_visible" />
                <label for="is_visible" class="ml-2.5 text-sm font-medium text-content-strong">Visible on website</label>
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="quote">Quote *</label>
                <textarea id="quote" rows="4" class="textarea" wire:model="form.quote"
                    placeholder="The team treated us like family…"></textarea>
                @error('form.quote') <p class="field__error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Testimonial</button>
        </div>
    </form>
</div>
