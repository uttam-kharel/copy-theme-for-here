<div class="space-y-5">
    <div class="editor-grid">
        @if (in_array($section->key, ['about', 'departments', 'services', 'doctors', 'testimonials', 'contact']))
            <div class="field">
                <label class="field__label" for="subheading-{{ $section->id }}">Eyebrow / Subheading</label>
                <input id="subheading-{{ $section->id }}" type="text" class="input" wire:model="subheading"
                    placeholder="Small label above the heading" />
            </div>
        @endif

        <div class="field {{ in_array($section->key, ['hero', 'stats', 'cta']) ? 'sm:col-span-2' : '' }}">
            <label class="field__label" for="heading-{{ $section->id }}">Heading</label>
            <input id="heading-{{ $section->id }}" type="text" class="input" wire:model="heading"
                placeholder="Section headline" />
        </div>

        @if (! in_array($section->key, ['stats']))
            <div class="field field--full">
                <label class="field__label" for="body-{{ $section->id }}">Body Text</label>
                <textarea id="body-{{ $section->id }}" rows="2" class="textarea !min-h-0"
                    wire:model="body"></textarea>
            </div>
        @endif
    </div>

    {{-- Section image (hero, about) --}}
    @if ($imageContentKey)
        <div class="field">
            <span class="field__label">{{ $section->key === 'hero' ? 'Hero Image' : 'About Image' }}</span>
            <div class="image-picker">
                @if ($currentImageUrl)
                    <img src="{{ $currentImageUrl }}" alt="" class="image-picker__thumb" />
                @else
                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-surface-muted text-content-muted">
                        <x-ui.icon name="image" class="h-6 w-6" />
                    </span>
                @endif

                <div class="flex-1">
                    <input type="file" accept="image/png,image/jpeg,image/webp"
                        class="file-input" wire:model="sectionImage" />
                    @error('sectionImage') <p class="field__error">{{ $message }}</p> @enderror
                    <p class="field__hint">JPG, PNG or WebP · max 4 MB</p>
                </div>
            </div>
            @if ($currentImageUrl)
                <button type="button" wire:click="removeSectionImage" class="btn btn--ghost btn--sm !text-red-600 mt-2">
                    <x-ui.icon name="trash" class="h-3.5 w-3.5" />
                    Remove image
                </button>
            @endif
        </div>
    @endif

    {{-- Repeatable blocks --}}
    @if ($section->key === 'stats')
        <div>
            <p class="field__label mb-2">Stat Items</p>
            <div class="block-list">
                @foreach ($blocks as $index => $block)
                    <div class="block-row" wire:key="stat-{{ $index }}">
                        <span class="block-row__handle"><x-ui.icon name="grip-vertical" class="h-4 w-4" /></span>
                        <input type="text" class="input block-row__field !w-24" style="flex: 0 0 6rem;"
                            wire:model="blocks.{{ $index }}.value" placeholder="25+" />
                        <input type="text" class="input block-row__field" wire:model="blocks.{{ $index }}.label"
                            placeholder="Years of Care" />
                        <span class="block-row__actions">
                            <button type="button" wire:click="moveBlock({{ $index }}, 'up')"
                                class="btn btn--ghost btn--icon"><x-ui.icon name="chevron-up" class="h-3.5 w-3.5" /></button>
                            <button type="button" wire:click="moveBlock({{ $index }}, 'down')"
                                class="btn btn--ghost btn--icon"><x-ui.icon name="chevron-down" class="h-3.5 w-3.5" /></button>
                            <button type="button" wire:click="removeBlock({{ $index }})"
                                class="btn btn--ghost btn--icon !text-red-600"><x-ui.icon name="trash" class="h-3.5 w-3.5" /></button>
                        </span>
                    </div>
                @endforeach
            </div>
            <button type="button" wire:click="addBlock" class="btn btn--outline btn--sm block-add">
                <x-ui.icon name="plus" class="h-4 w-4" />
                Add Stat
            </button>
        </div>
    @elseif ($section->key === 'about')
        <div>
            <p class="field__label mb-2">Checklist Bullets</p>
            <div class="block-list">
                @foreach ($blocks as $index => $block)
                    <div class="block-row" wire:key="bullet-{{ $index }}">
                        <span class="block-row__handle"><x-ui.icon name="grip-vertical" class="h-4 w-4" /></span>
                        <x-ui.icon name="check-circle" class="h-4 w-4 shrink-0 text-primary-600 dark:text-primary-400" />
                        <input type="text" class="input block-row__field" wire:model="blocks.{{ $index }}.text"
                            placeholder="300-bed facility…" />
                        <span class="block-row__actions">
                            <button type="button" wire:click="moveBlock({{ $index }}, 'up')"
                                class="btn btn--ghost btn--icon"><x-ui.icon name="chevron-up" class="h-3.5 w-3.5" /></button>
                            <button type="button" wire:click="moveBlock({{ $index }}, 'down')"
                                class="btn btn--ghost btn--icon"><x-ui.icon name="chevron-down" class="h-3.5 w-3.5" /></button>
                            <button type="button" wire:click="removeBlock({{ $index }})"
                                class="btn btn--ghost btn--icon !text-red-600"><x-ui.icon name="trash" class="h-3.5 w-3.5" /></button>
                        </span>
                    </div>
                @endforeach
            </div>
            <button type="button" wire:click="addBlock" class="btn btn--outline btn--sm block-add">
                <x-ui.icon name="plus" class="h-4 w-4" />
                Add Bullet
            </button>
        </div>
    @endif

    <div class="flex items-center justify-between border-t border-line pt-4">
        <p class="text-xs text-content-muted">Changes go live immediately after saving.</p>
        <button type="button" wire:click="save" class="btn btn--primary btn--sm">
            <x-ui.icon name="save" class="h-4 w-4" />
            Save Section
        </button>
    </div>
</div>
