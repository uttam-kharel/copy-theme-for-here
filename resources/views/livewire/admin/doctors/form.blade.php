@php
    $departments = \App\Models\Department::query()->orderBy('name')->pluck('name', 'id')->all();
@endphp

<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'Add' }} Doctor</h1>
            <p class="admin-page-header__subtitle">Shown in the doctors grid and directory.</p>
        </div>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field__label" for="name">Full Name *</label>
                <input id="name" type="text" class="input" wire:model.blur="form.name" placeholder="Dr. Anil Mehta" />
                @error('form.name') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="designation">Designation *</label>
                <input id="designation" type="text" class="input" wire:model.blur="form.designation"
                    placeholder="Sr. Interventional Cardiologist" />
                @error('form.designation') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="department_id">Department</label>
                <select id="department_id" class="select" wire:model="form.department_id">
                    <option value="">— None —</option>
                    @foreach ($departments as $id => $name)
                        <option value="{{ $id }}" @selected($form->department_id == $id)>{{ $name }}</option>
                    @endforeach
                </select>
                @error('form.department_id') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="qualification">Qualification</label>
                <input id="qualification" type="text" class="input" wire:model="form.qualification"
                    placeholder="MBBS, MD, DM (Cardiology)" />
                @error('form.qualification') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="education">Education</label>
                <textarea id="education" rows="2" class="textarea" wire:model="form.education"
                    placeholder="e.g. Maulana Azad Medical College, New Delhi; Fellowship, Narayana Hrudayalaya"></textarea>
                @error('form.education') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="experience_years">Years of Experience</label>
                <input id="experience_years" type="number" class="input" wire:model="form.experience_years"
                    placeholder="e.g. 15" min="0" max="60" />
                @error('form.experience_years') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="opd_times">OPD Schedule</label>
                <input id="opd_times" type="text" class="input" wire:model="form.opd_times"
                    placeholder="e.g. Mon, Wed, Fri: 9:00 AM – 1:00 PM" />
                @error('form.opd_times') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="languages">Languages</label>
                <input id="languages" type="text" class="input" wire:model="form.languages"
                    placeholder="e.g. English, Hindi" />
                @error('form.languages') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="achievements">Achievements & Awards</label>
                <textarea id="achievements" rows="2" class="textarea" wire:model="form.achievements"
                    placeholder="Key achievements, publications, awards..."></textarea>
                @error('form.achievements') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="bio">Short Bio</label>
                <textarea id="bio" rows="3" class="textarea" wire:model="form.bio"></textarea>
                @error('form.bio') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="photo">Photo</label>
                <div class="image-picker">
                    @if ($form->photo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                        <img src="{{ $form->photo->temporaryUrl() }}" alt="" class="image-picker__thumb" />
                    @elseif ($record?->photo)
                        <img src="{{ Storage::url($record->photo) }}" alt="" class="image-picker__thumb" />
                    @else
                        <span
                            class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-surface-muted text-content-muted">
                            <x-ui.icon name="image" class="h-6 w-6" />
                        </span>
                    @endif

                    <div class="flex-1">
                        <input id="photo" type="file" accept="image/png,image/jpeg,image/webp"
                            class="file-input" wire:model="form.photo" />
                        @error('form.photo') <p class="field__error">{{ $message }}</p> @enderror
                        <p class="field__hint">JPG, PNG or WebP · max 2 MB · square images look best.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center pb-1 sm:col-span-2">
                <input type="checkbox" id="is_visible" class="checkbox" wire:model="form.is_visible" />
                <label for="is_visible" class="ml-2.5 text-sm font-medium text-content-strong">Visible on website</label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Doctor</button>
        </div>
    </form>
</div>
