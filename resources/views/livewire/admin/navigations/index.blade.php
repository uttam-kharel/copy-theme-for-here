<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Navigation</h1>
            <p class="admin-page-header__subtitle">Manage header and footer navigation items.</p>
        </div>
        <a href="{{ route('admin.navigations.create') }}" class="btn btn--primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Item
        </a>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Label</th>
                    <th>Position</th>
                    <th>Link</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="nav-{{ $record->id }}">
                        <td class="w-24">
                            <span class="inline-flex items-center gap-1">
                                <button wire:click="moveUp({{ $record->id }})" class="btn btn--ghost btn--icon"
                                    title="Move up"><x-ui.icon name="chevron-up" class="h-4 w-4" /></button>
                                <button wire:click="moveDown({{ $record->id }})" class="btn btn--ghost btn--icon"
                                    title="Move down"><x-ui.icon name="chevron-down" class="h-4 w-4" /></button>
                            </span>
                        </td>
                        <td>
                            <span class="flex items-center gap-3">
                                @if ($record->icon)
                                    <span
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                                        <x-ui.icon :name="$record->icon" class="h-4.5 w-4.5" />
                                    </span>
                                @endif
                                <span>
                                    <span class="block table__title">{{ $record->label }}</span>
                                    @if ($record->children->isNotEmpty())
                                        <span class="text-xs text-content-muted">
                                            {{ $record->children->count() }} child {{ Str::plural('item', $record->children->count()) }}
                                        </span>
                                    @endif
                                </span>
                            </span>
                        </td>
                        <td>
                            <x-ui.badge :variant="match($record->position) {
                                'header' => 'info',
                                'footer' => 'warning',
                                'both' => 'success',
                                default => 'muted',
                            }">
                                {{ $record->position }}
                            </x-ui.badge>
                        </td>
                        <td class="text-sm text-content-muted">
                            @if ($record->route)
                                <code class="text-xs">{{ $record->route }}</code>
                            @elseif ($record->url)
                                <span class="text-xs">{{ Str::limit($record->url, 30) }}</span>
                            @else
                                <span class="text-xs italic">—</span>
                            @endif
                        </td>
                        <td>
                            <button wire:click="toggleVisibility({{ $record->id }})">
                                <x-ui.badge :variant="$record->is_visible ? 'success' : 'muted'">
                                    {{ $record->is_visible ? 'Visible' : 'Hidden' }}
                                </x-ui.badge>
                            </button>
                        </td>
                        <td class="text-right">
                            <span class="inline-flex gap-1">
                                <a href="{{ route('admin.navigations.edit', $record) }}" class="btn btn--ghost btn--icon"
                                    title="Edit"><x-ui.icon name="pencil" class="h-4 w-4" /></a>
                                <button wire:click="deleteRecord({{ $record->id }})"
                                    wire:confirm="Delete "{{ $record->label }}" and all children?" class="btn btn--ghost btn--icon !text-red-600"
                                    title="Delete"><x-ui.icon name="trash" class="h-4 w-4" /></button>
                            </span>
                        </td>
                    </tr>

                    @foreach ($record->children as $child)
                        <tr wire:key="nav-child-{{ $child->id }}" class="bg-surface-muted/50">
                            <td class="w-24">
                                <span class="inline-flex items-center gap-1 pl-6">
                                    <button wire:click="moveUp({{ $child->id }})" class="btn btn--ghost btn--icon"
                                        title="Move up"><x-ui.icon name="chevron-up" class="h-3.5 w-3.5" /></button>
                                    <button wire:click="moveDown({{ $child->id }})" class="btn btn--ghost btn--icon"
                                        title="Move down"><x-ui.icon name="chevron-down" class="h-3.5 w-3.5" /></button>
                                </span>
                            </td>
                            <td>
                                <span class="flex items-center gap-3 pl-6">
                                    @if ($child->icon)
                                        <span
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                                            <x-ui.icon :name="$child->icon" class="h-4 w-4" />
                                        </span>
                                    @endif
                                    <span class="table__title">{{ $child->label }}</span>
                                </span>
                            </td>
                            <td>
                                <x-ui.badge variant="muted">child</x-ui.badge>
                            </td>
                            <td class="text-sm text-content-muted">
                                @if ($child->route)
                                    <code class="text-xs">{{ $child->route }}</code>
                                @elseif ($child->url)
                                    <span class="text-xs">{{ Str::limit($child->url, 30) }}</span>
                                @endif
                            </td>
                            <td>
                                <button wire:click="toggleVisibility({{ $child->id }})">
                                    <x-ui.badge :variant="$child->is_visible ? 'success' : 'muted'">
                                        {{ $child->is_visible ? 'Visible' : 'Hidden' }}
                                    </x-ui.badge>
                                </button>
                            </td>
                            <td class="text-right">
                                <span class="inline-flex gap-1">
                                    <a href="{{ route('admin.navigations.edit', $child) }}" class="btn btn--ghost btn--icon"
                                        title="Edit"><x-ui.icon name="pencil" class="h-4 w-4" /></a>
                                    <button wire:click="deleteRecord({{ $child->id }})"
                                        wire:confirm="Delete "{{ $child->label }}"?" class="btn btn--ghost btn--icon !text-red-600"
                                        title="Delete"><x-ui.icon name="trash" class="h-4 w-4" /></button>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        @if ($records->isEmpty())
            <x-ui.empty-state icon="layers" title="No navigation items"
                description="Add your first navigation item to get started." />
        @endif
    </div>
</div>
