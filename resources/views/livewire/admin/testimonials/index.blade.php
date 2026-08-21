<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Testimonials</h1>
            <p class="admin-page-header__subtitle">Patient stories shown on the homepage.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn--primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            Add Testimonial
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
                    <th>Patient</th>
                    <th>Quote</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="testimonial-{{ $record->id }}">
                        <td class="w-24">
                            <span class="inline-flex items-center gap-1">
                                <button wire:click="moveUp({{ $record->id }})" class="btn btn--ghost btn--icon"
                                    title="Move up"><x-ui.icon name="chevron-up" class="h-4 w-4" /></button>
                                <button wire:click="moveDown({{ $record->id }})" class="btn btn--ghost btn--icon"
                                    title="Move down"><x-ui.icon name="chevron-down" class="h-4 w-4" /></button>
                            </span>
                        </td>
                        <td>
                            <span class="block table__title">{{ $record->patient_name }}</span>
                            <span class="text-xs text-content-muted">{{ $record->location }}</span>
                        </td>
                        <td class="max-w-xs"><span class="line-clamp-2 text-sm">{{ $record->quote }}</span></td>
                        <td>
                            <span class="inline-flex gap-0.5 text-accent-500">
                                @for ($i = 1; $i <= 5; $i++)
                                    <x-ui.icon name="star" class="h-3.5 w-3.5"
                                        @class(['opacity-25' => $i > $record->rating]) />
                                @endfor
                            </span>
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
                                <a href="{{ route('admin.testimonials.edit', $record) }}" class="btn btn--ghost btn--icon"
                                    title="Edit"><x-ui.icon name="pencil" class="h-4 w-4" /></a>
                                <button wire:click="deleteRecord({{ $record->id }})"
                                    wire:confirm="Delete this testimonial?" class="btn btn--ghost btn--icon !text-red-600"
                                    title="Delete"><x-ui.icon name="trash" class="h-4 w-4" /></button>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($records->isEmpty())
            <x-ui.empty-state icon="quote" title="No testimonials yet"
                description="Add your first patient story to get started." />
        @endif
    </div>
</div>
