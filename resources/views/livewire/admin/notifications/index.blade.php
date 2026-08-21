<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Notifications</h1>
            <p class="admin-page-header__subtitle">Manage popup notifications shown to visitors.</p>
        </div>
        <a href="{{ route('admin.notifications.create') }}" class="btn btn--primary" wire:navigate>
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Notification
        </a>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    @if ($records->isEmpty())
        <x-ui.empty-state icon="bell" title="No notifications yet"
            description="Create a notification to show a popup to your visitors." />
    @else
        <div class="space-y-3">
            @foreach ($records as $record)
                <div class="card flex flex-wrap items-center gap-4 p-4 sm:p-5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                        {{ match($record->type) {
                            'success' => 'bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-300',
                            'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
                            'error' => 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300',
                            default => 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300',
                        } }}">
                        <x-ui.icon name="bell" class="h-5 w-5" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-content-strong">{{ $record->title }}</p>
                        <p class="mt-0.5 text-xs text-content-muted">{{ Str::limit($record->body, 80) }}</p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <span class="badge badge--{{ $record->type === 'warning' ? 'warning' : ($record->type === 'error' ? 'danger' : 'primary') }}">
                                {{ ucfirst($record->type) }}
                            </span>
                            @if ($record->ends_at)
                                <span class="badge badge--muted">
                                    Expires: {{ $record->ends_at->format('M j, Y') }}
                                </span>
                            @endif
                            @if (! $record->is_visible)
                                <span class="badge badge--muted">Hidden</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.notifications.edit', $record) }}" class="btn btn--ghost btn--sm" wire:navigate>
                            <x-ui.icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                        <button type="button" class="btn btn--danger btn--sm"
                            wire:click="delete({{ $record->id }})"
                            wire:confirm="Delete this notification?">
                            <x-ui.icon name="trash-2" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
