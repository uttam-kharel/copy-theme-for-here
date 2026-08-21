<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Health Packages</h1>
            <p class="admin-page-header__subtitle">Manage health check-up packages shown to visitors.</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="btn btn--primary" wire:navigate>
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Package
        </a>
    </div>

    @if (session('status'))
        <x.ui.alert variant="success" class="mb-4">{{ session('status') }}</x.ui.alert>
    @endif

    @if ($records->isEmpty())
        <x-ui.empty-state icon="package" title="No packages yet"
            description="Create a health package to offer to your visitors." />
    @else
        <div class="space-y-3">
            @foreach ($records as $record)
                <div class="card flex flex-wrap items-center gap-4 p-4 sm:p-5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                        <x-ui.icon name="heart" class="h-5 w-5" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-content-strong">{{ $record->name }}</p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <span class="badge badge--primary">₹{{ number_format($record->price) }}</span>
                            @if ($record->original_price)
                                <span class="badge badge--muted line-through">₹{{ number_format($record->original_price) }}</span>
                            @endif
                            @if ($record->is_popular)
                                <span class="badge badge--success">Popular</span>
                            @endif
                            @if (! $record->is_visible)
                                <span class="badge badge--muted">Hidden</span>
                            @endif
                        </div>
                        @if ($record->features)
                            <p class="mt-1 text-xs text-content-muted">{{ count($record->features) }} tests included</p>
                        @endif
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.packages.edit', $record) }}" class="btn btn--ghost btn--sm" wire:navigate>
                            <x-ui.icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                        <button type="button" class="btn btn--danger btn--sm"
                            wire:click="delete({{ $record->id }})"
                            wire:confirm="Delete this package?">
                            <x-ui.icon name="trash-2" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
