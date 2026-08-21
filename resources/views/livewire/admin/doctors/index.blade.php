<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Doctors</h1>
            <p class="admin-page-header__subtitle">Specialists shown on the website.</p>
        </div>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn--primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            Add Doctor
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
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="doctor-{{ $record->id }}">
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
                                @if ($record->photo)
                                    <img src="{{ Storage::url($record->photo) }}" alt=""
                                        class="h-10 w-10 rounded-full object-cover" />
                                @else
                                    <span
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                                        {{ substr(str_replace('Dr. ', '', $record->name), 0, 1) }}
                                    </span>
                                @endif
                                <span>
                                    <span class="block table__title">{{ $record->name }}</span>
                                    <span class="text-xs text-content-muted">{{ $record->designation }}</span>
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
                                <a href="{{ route('admin.doctors.edit', $record) }}" class="btn btn--ghost btn--icon"
                                    title="Edit"><x-ui.icon name="pencil" class="h-4 w-4" /></a>
                                <button wire:click="deleteRecord({{ $record->id }})"
                                    wire:confirm="Delete “{{ $record->name }}”?" class="btn btn--ghost btn--icon !text-red-600"
                                    title="Delete"><x-ui.icon name="trash" class="h-4 w-4" /></button>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($records->isEmpty())
            <x-ui.empty-state icon="stethoscope" title="No doctors yet"
                description="Add your first doctor to get started." />
        @endif
    </div>
</div>
