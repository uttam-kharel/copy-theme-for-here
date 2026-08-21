<div x-data="{ viewer: @js($active?->id) }">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Messages</h1>
            <p class="admin-page-header__subtitle">Enquiries submitted through the contact form.</p>
        </div>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Received</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="message-{{ $record->id }}" @class(['bg-surface-muted' => ! $record->is_read])>
                        <td>
                            <span class="block table__title">{{ $record->name }}</span>
                            <span class="text-xs text-content-muted">{{ $record->email }}</span>
                        </td>
                        <td class="max-w-xs"><span class="line-clamp-1">{{ $record->subject ?? '—' }}</span></td>
                        <td class="whitespace-nowrap">{{ $record->created_at->format('M j, g:i A') }}</td>
                        <td>
                            <x-ui.badge :variant="$record->is_read ? 'muted' : 'primary'">
                                {{ $record->is_read ? 'Read' : 'New' }}
                            </x-ui.badge>
                        </td>
                        <td class="text-right">
                            <span class="inline-flex gap-1">
                                <button wire:click="open({{ $record->id }})" class="btn btn--ghost btn--icon" title="Open"
                                    x-on:click="viewer = {{ $record->id }}">
                                    <x-ui.icon name="search" class="h-4 w-4" />
                                </button>
                                <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="Delete this message?"
                                    class="btn btn--ghost btn--icon !text-red-600" title="Delete">
                                    <x-ui.icon name="trash" class="h-4 w-4" />
                                </button>
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($records->isEmpty())
            <x-ui.empty-state icon="inbox" title="No messages yet"
                description="Contact form submissions will appear here." />
        @endif
    </div>

    <div class="mt-5">{{ $records->links() }}</div>

    {{-- Message viewer modal --}}
    @if ($active)
        <div class="modal-backdrop" style="position: fixed;" wire:key="viewer-{{ $active->id }}"
            x-data x-show="true" x-cloak x-on:keydown.escape.window="$wire.set('active', null)">
            <div class="modal-panel" @click.outside="$wire.set('active', null)">
                <header class="modal-panel__header">
                    <h2 class="modal-panel__title">{{ $active->subject ?? 'Message from ' . $active->name }}</h2>
                    <button type="button" class="btn btn--ghost btn--icon" wire:click="$set('active', null)"
                        aria-label="Close">
                        <x-ui.icon name="x" class="h-4 w-4" />
                    </button>
                </header>
                <div class="modal-panel__body space-y-4">
                    <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-content-muted">
                        <span><strong class="text-content-strong">{{ $active->name }}</strong></span>
                        <span>{{ $active->email }}</span>
                        @if ($active->phone)
                            <span>{{ $active->phone }}</span>
                        @endif
                        <span>{{ $active->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                    <p class="whitespace-pre-line rounded-xl bg-surface-muted p-4 text-sm leading-relaxed text-content">
                        {{ $active->message }}
                    </p>
                </div>
                <footer class="modal-panel__footer">
                    <a href="mailto:{{ $active->email }}?subject=Re: {{ rawurlencode($active->subject ?? 'Your enquiry') }}"
                        class="btn btn--primary btn--sm">
                        <x-ui.icon name="mail" class="h-4 w-4" />
                        Reply by Email
                    </a>
                </footer>
            </div>
        </div>
    @endif
</div>
