<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Page Builder — Homepage</h1>
            <p class="admin-page-header__subtitle">Reorder, hide or edit any section of the landing page.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn btn--outline">
            <x-ui.icon name="external-link" class="h-4 w-4" />
            Preview Site
        </a>
    </div>

    <div class="cms-toolbar">
        <p class="text-sm text-content-muted">
            {{ $sections->where('is_visible', true)->count() }} of {{ $sections->count() }} sections visible ·
            order matches the live page top-to-bottom.
        </p>
    </div>

    @foreach ($sections as $section)
        <div class="section-row {{ ! $section->is_visible ? 'is-hidden' : '' }} {{ $editingId === $section->id ? 'is-editing' : '' }}"
            wire:key="section-{{ $section->id }}">
            <div class="section-row__main">
                <span class="section-row__order">{{ $loop->iteration }}</span>

                <div>
                    <p class="section-row__name">{{ $section->name }}</p>
                    <p class="section-row__key">{{ $section->key }}</p>
                </div>

                @if ($section->heading)
                    <p class="section-row__heading-preview">“{{ $section->heading }}”</p>
                @endif

                <div class="section-row__actions">
                    <button wire:click="move({{ $section->id }}, 'up')" class="btn btn--ghost btn--icon"
                        title="Move up" @disabled($loop->first)>
                        <x-ui.icon name="chevron-up" class="h-4 w-4" />
                    </button>
                    <button wire:click="move({{ $section->id }}, 'down')" class="btn btn--ghost btn--icon"
                        title="Move down" @disabled($loop->last)>
                        <x-ui.icon name="chevron-down" class="h-4 w-4" />
                    </button>
                    <button wire:click="toggleVisibility({{ $section->id }})" title="Toggle visibility">
                        <x-ui.badge :variant="$section->is_visible ? 'success' : 'muted'">
                            <x-ui.icon :name="$section->is_visible ? 'eye' : 'eye-off'" class="h-3.5 w-3.5" />
                            {{ $section->is_visible ? 'Visible' : 'Hidden' }}
                        </x-ui.badge>
                    </button>
                    <button wire:click="edit({{ $section->id }})"
                        class="btn btn--sm {{ $editingId === $section->id ? 'btn--secondary' : 'btn--outline' }}">
                        <x-ui.icon name="pencil" class="h-3.5 w-3.5" />
                        {{ $editingId === $section->id ? 'Close' : 'Edit' }}
                    </button>
                </div>
            </div>

            @if ($editingId === $section->id)
                <div class="section-row__editor">
                    <livewire:cms.block-editor :section="$section" :key="'block-editor-' . $section->id" />
                </div>
            @endif
        </div>
    @endforeach
</div>
