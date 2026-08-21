<div class="mx-auto max-w-3xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">{{ $record->exists ?? false ? 'Edit' : 'New' }} Blog Post</h1>
            <p class="admin-page-header__subtitle">Articles appear under the website blog.</p>
        </div>
        <a href="{{ route('admin.posts.index') }}" class="btn btn--ghost">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            Back
        </a>
    </div>

    <form wire:submit="save" class="card space-y-5 p-6">
        <div class="field">
            <label class="field__label" for="title">Title *</label>
            <input id="title" type="text" class="input" wire:model.blur="form.title"
                placeholder="10 Heart-Healthy Habits" />
            @error('form.title') <p class="field__error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-[1fr_12rem]">
            <div class="field">
                <label class="field__label" for="slug">Slug *</label>
                <input id="slug" type="text" class="input" wire:model.blur="form.slug" />
                @error('form.slug') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="status">Status</label>
                <select id="status" class="select" wire:model="form.status">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
                @error('form.status') <p class="field__error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="field">
            <label class="field__label" for="excerpt">Excerpt</label>
            <textarea id="excerpt" rows="2" class="textarea !min-h-0" wire:model="form.excerpt"></textarea>
            @error('form.excerpt') <p class="field__error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label class="field__label" for="body">Body *</label>
            <textarea id="body" rows="12" class="textarea" wire:model="form.body"></textarea>
            @error('form.body') <p class="field__error">{{ $message }}</p> @enderror
        </div>

        <div class="field">
            <label class="field__label" for="cover_image">Cover Image</label>
            <div class="image-picker">
                @if ($form->cover_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                    <img src="{{ $form->cover_image->temporaryUrl() }}" alt="" class="image-picker__thumb" />
                @elseif ($record?->cover_image)
                    <img src="{{ Storage::url($record->cover_image) }}" alt="" class="image-picker__thumb" />
                @else
                    <span
                        class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-surface-muted text-content-muted">
                        <x-ui.icon name="image" class="h-6 w-6" />
                    </span>
                @endif

                <div class="flex-1">
                    <input id="cover_image" type="file" accept="image/png,image/jpeg,image/webp"
                        class="file-input" wire:model="form.cover_image" />
                    @error('form.cover_image') <p class="field__error">{{ $message }}</p> @enderror
                    <p class="field__hint">JPG, PNG or WebP · max 4 MB · 16:9 recommended.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-line pt-5">
            <button type="submit" class="btn btn--primary">Save Post</button>
        </div>
    </form>
</div>
