<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Media Library</h1>
            <p class="admin-page-header__subtitle">Images uploaded for use across the website.</p>
        </div>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="card mb-6 p-5">
        <label class="field__label mb-2 block">Upload images</label>
        <input type="file" multiple accept="image/png,image/jpeg,image/webp,image/svg+xml"
            class="file-input" wire:model="uploads" />
        @error('uploads.*') <p class="field__error">{{ $message }}</p> @enderror
        <p class="field__hint mt-2">JPG, PNG, WebP or SVG · max 4 MB each.</p>

        @if (is_array($uploads) && count($uploads))
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($uploads as $file)
                    @if ($file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                        <img src="{{ $file->temporaryUrl() }}" alt="" class="h-16 w-16 rounded-lg object-cover" />
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    @if ($items->isEmpty())
        <div class="card">
            <x-ui.empty-state icon="image" title="No media yet"
                description="Upload images to build your library." />
        </div>
    @else
        <div class="media-grid">
            @foreach ($items as $item)
                <figure class="card overflow-hidden !m-0" wire:key="media-{{ $item->id }}">
                    <img src="{{ $item->url() }}" alt="{{ $item->name }}" loading="lazy"
                        class="aspect-[4/3] w-full object-cover" />
                    <figcaption class="flex items-center justify-between gap-2 p-3">
                        <span class="min-w-0">
                            <span class="block truncate text-xs font-medium text-content-strong">{{ $item->name }}</span>
                            <span class="text-[11px] text-content-muted">{{ number_format($item->size / 1024) }} KB ·
                                {{ $item->created_at->format('M j') }}</span>
                        </span>
                        <span class="flex shrink-0 gap-1">
                            <button type="button" x-data
                                x-on:click="navigator.clipboard.writeText('{{ $item->url() }}'); $el.classList.add('!text-primary-600')"
                                class="btn btn--ghost btn--icon" title="Copy URL">
                                <x-ui.icon name="external-link" class="h-4 w-4" />
                            </button>
                            <button wire:click="deleteRecord({{ $item->id }})" wire:confirm="Delete this file?"
                                class="btn btn--ghost btn--icon !text-red-600" title="Delete">
                                <x-ui.icon name="trash" class="h-4 w-4" />
                            </button>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="mt-5">{{ $items->links() }}</div>
    @endif
</div>
