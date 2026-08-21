<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Services</h1>
            <p class="admin-page-header__subtitle">Medical services displayed on the website.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn--primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Service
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
                    <th>Service</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="service-{{ $record->id }}">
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
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                                    <x-ui.icon :name="$record->icon" class="h-4.5 w-4.5" />
                                </span>
                                <span>
                                    <span class="block table__title">{{ $record->title }}</span>
                                    <span class="line-clamp-1 max-w-xs text-xs text-content-muted">{{ $record->description }}</span>
                                </span>
                            </span>
                        </td>
                        <td>{{ $record->department?->name ?? '—' }}</td>
                        <td>
                            <button wire:click="toggleVisibility({{ $record->id }})">
                                <x-ui.badge :variant="$record->is_visible ? 'success' : 'muted'">
                                    {{ $record->is_visible ? 'Visible' : 'Hidden' }}
                                </x-ui.badge>
                            </button>
                        </td>
                        <td class="text-right">
                            <span class="inline-flex gap-1">
                                <a href="{{ route('admin.services.edit', $record) }}" class="btn btn--ghost btn--icon"
                                    title="Edit"><x-ui.icon name="pencil" class="h-4 w-4" /></a>
                                <button wire:click="deleteRecord({{ $record->id }})"
                                    wire:confirm="Delete “{{ $record->title }}”?" class="btn btn--ghost btn--icon !text-red-600"
                                    title="Delete"><x-ui.icon name="trash" class="h-4 w-4" /></button>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($records->isEmpty())
            <x-ui.empty-state icon="clipboard-check" title="No services yet"
                description="Add your first service to get started." />
        @endif
    </div>
</div>
