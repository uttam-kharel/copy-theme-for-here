@php
    $parentOptions = \App\Models\Navigation::query()
        ->topLevel()
        ->where('id', '!=', $record->id ?? 0)
        ->orderBy('label')
        ->pluck('label', 'id')
        ->all();

    $availableIcons = [
        'home', 'info', 'layers', 'clipboard-check', 'stethoscope', 'newspaper', 'mail',
        'calendar', 'phone', 'map-pin', 'clock', 'users', 'star', 'heart-pulse',
        'brain', 'bone', 'baby', 'eye', 'microscope', 'ambulance', 'pill', 'activity',
        'external-link', 'search', 'settings', 'dashboard', 'briefcase', 'inbox',
    ];

    $availableRoutes = [
        'home' => 'Home',
        'departments' => 'Departments',
        'departments.show' => 'Department Detail',
        'services' => 'Services',
        'doctors' => 'Doctors',
        'doctors.show' => 'Doctor Profile',
        'blog.index' => 'Blog',
        'blog.show' => 'Blog Post',
        'contact' => 'Contact',
    ];
@endphp

<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Navigation Item</h1>
            <p class="admin-page-header__subtitle">Appears in the website header and/or footer.</p>
        </div>
        <a href="{{ route('admin.navigations.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field__label" for="label">Label *</label>
                <input id="label" type="text" class="input" wire:model.blur="form.label" placeholder="About Us" />
                @error('form.label') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="parent_id">Parent Item</label>
                <select id="parent_id" class="select" wire:model="form.parent_id">
                    <option value="">— None (top-level) —</option>
                    @foreach ($parentOptions as $id => $name)
                        <option value="{{ $id }}" @selected($form->parent_id == $id)>{{ $name }}</option>
                    @endforeach
                </select>
                @error('form.parent_id') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="icon">Icon</label>
                <select id="icon" class="select" wire:model.live="form.icon">
                    <option value="">— None —</option>
                    @foreach ($availableIcons as $icon)
                        <option value="{{ $icon }}">{{ Str::headline($icon) }}</option>
                    @endforeach
                </select>
                @error('form.icon') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="position">Position *</label>
                <select id="position" class="select" wire:model="form.position">
                    <option value="header">Header only</option>
                    <option value="footer">Footer only</option>
                    <option value="both">Header & Footer</option>
                </select>
                @error('form.position') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="route">Route</label>
                <select id="route" class="select" wire:model="form.route">
                    <option value="">— None (use URL) —</option>
                    @foreach ($availableRoutes as $name => $label)
                        <option value="{{ $name }}" @selected($form->route === $name)>{{ $label }} ({{ $name }})</option>
                    @endforeach
                </select>
                @error('form.route') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="url">Custom URL</label>
                <input id="url" type="text" class="input" wire:model="form.url"
                    placeholder="https://example.com or /page" />
                <p class="field__hint">Used when no route is selected.</p>
                @error('form.url') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pb-1 sm:col-span-2">
                <input type="checkbox" id="is_visible" class="checkbox" wire:model="form.is_visible" />
                <label for="is_visible" class="ml-2.5 text-sm font-medium text-content-strong">Visible on website</label>
            </div>
        </div>

        @if ($form->icon)
            <div class="flex items-center gap-3 border-t border-line pt-5">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                    <x-ui.icon :name="$form->icon" class="h-6 w-6" />
                </span>
                <span class="text-sm text-content-muted">Icon preview</span>
            </div>
        @endif

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Navigation Item</button>
        </div>
    </form>
</div>
