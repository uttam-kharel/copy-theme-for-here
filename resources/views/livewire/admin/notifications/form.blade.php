<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Notification</h1>
            <p class="admin-page-header__subtitle">Create a popup notification for website visitors.</p>
        </div>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field sm:col-span-2">
                <label class="field__label" for="notif-title">Title *</label>
                <input id="notif-title" type="text" class="input" wire:model="form.title"
                    placeholder="e.g. New OPD Timings" />
                @error('form.title') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="notif-body">Message *</label>
                <textarea id="notif-body" rows="3" class="textarea" wire:model="form.body"
                    placeholder="Notification message to display..."></textarea>
                @error('form.body') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field sm:col-span-2">
                <label class="field__label" for="notif-image">Popup Image URL (optional)</label>
                <input id="notif-image" type="text" class="input" wire:model="form.image"
                    placeholder="/images/promo-banner.jpg" />
                <p class="field__hint">Enter an image path or URL for the popup banner</p>
            </div>

            <div class="field">
                <label class="field__label" for="notif-type">Type</label>
                <select id="notif-type" class="select" wire:model="form.type">
                    <option value="info">Info (blue)</option>
                    <option value="success">Success (green)</option>
                    <option value="warning">Warning (amber)</option>
                    <option value="error">Error (red)</option>
                </select>
                @error('form.type') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="notif-visible">Visible</label>
                <label class="flex items-center gap-2 mt-1">
                    <input type="checkbox" class="checkbox" wire:model="form.is_visible" />
                    <span class="text-sm text-content-muted">Show to visitors</span>
                </label>
            </div>

            <div class="field">
                <label class="field__label" for="notif-starts">Start Date (optional)</label>
                <input id="notif-starts" type="datetime-local" class="input" wire:model="form.starts_at" />
                <p class="field__hint">Leave empty to show immediately</p>
                @error('form.starts_at') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="notif-ends">End Date (optional)</label>
                <input id="notif-ends" type="datetime-local" class="input" wire:model="form.ends_at" />
                <p class="field__hint">Leave empty to show indefinitely</p>
                @error('form.ends_at') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="notif-btn-label">Button Label (optional)</label>
                <input id="notif-btn-label" type="text" class="input" wire:model="form.button_label"
                    placeholder="e.g. Learn More" />
            </div>

            <div class="field">
                <label class="field__label" for="notif-btn-url">Button URL (optional)</label>
                <input id="notif-btn-url" type="text" class="input" wire:model="form.button_url"
                    placeholder="https://..." />
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.notifications.index') }}" class="btn btn--ghost" wire:navigate>Cancel</a>
            <button type="submit" class="btn btn--primary">
                <x-ui.icon name="save" class="h-4.5 w-4.5" />
                {{ $record->exists ?? false ? 'Update' : 'Create' }} Notification
            </button>
        </div>
    </form>
</div>
