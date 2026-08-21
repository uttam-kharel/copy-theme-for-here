<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Careers</h1>
            <p class="admin-page-header__subtitle">Manage job listings and view applications.</p>
        </div>
        <a href="{{ route('admin.careers.create') }}" class="btn btn--primary" wire:navigate>
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Job Listing
        </a>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    @if ($records->isEmpty())
        <x-ui.empty-state icon="briefcase" title="No job listings yet"
            description="Create a job listing to start receiving applications." />
    @else
        <div class="space-y-3">
            @foreach ($records as $record)
                <div class="card flex flex-wrap items-center gap-4 p-4 sm:p-5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300">
                        <x-ui.icon name="briefcase" class="h-5 w-5" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-content-strong">{{ $record->title }}</p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            @if ($record->department)
                                <span class="badge badge--primary">{{ $record->department }}</span>
                            @endif
                            <span class="badge badge--muted">{{ $record->type }}</span>
                            @if ($record->location)
                                <span class="badge badge--muted">{{ $record->location }}</span>
                            @endif
                            @if (! $record->is_visible)
                                <span class="badge badge--muted">Hidden</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-content-muted">
                            {{ $record->applications()->count() }} application(s) · Posted {{ $record->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.careers.edit', $record) }}" class="btn btn--ghost btn--sm" wire:navigate>
                            <x-ui.icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                        <button type="button" class="btn btn--danger btn--sm"
                            wire:click="delete({{ $record->id }})"
                            wire:confirm="Delete this job listing?">
                            <x-ui.icon name="trash-2" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
