@php
    $departments = \App\Models\Department::query()->orderBy('name')->pluck('name', 'id')->all();
@endphp

<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Service</h1>
            <p class="admin-page-header__subtitle">Displayed in the services grid.</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field sm:col-span-2">
                <label class="field__label" for="title">Title *</label>
                <input id="title" type="text" class="input" wire:model.blur="form.title"
                    placeholder="24×7 Emergency & Trauma" />
                @error('form.title') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="department_id">Department</label>
                <select id="department_id" class="select" wire:model="form.department_id">
                    <option value="">— General / none —</option>
                    @foreach ($departments as $id => $name)
                        <option value="{{ $id }}" @selected($form->department_id == $id)>{{ $name }}</option>
                    @endforeach
                </select>
                @error('form.department_id') <p class="field__error">{{ $message }}</p> @enderror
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

            <div class="field sm:col-span-2">
                <label class="field__label" for="description">Description</label>
                <textarea id="description" rows="3" class="textarea" wire:model="form.description"></textarea>
                @error('form.description') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pb-1 sm:col-span-2">
                <input type="checkbox" id="is_visible" class="checkbox" wire:model="form.is_visible" />
                <label for="is_visible" class="ml-2.5 text-sm font-medium text-content-strong">Visible on website</label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Service</button>
        </div>
    </form>
</div>
