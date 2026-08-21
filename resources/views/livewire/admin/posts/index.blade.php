<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Blog Posts</h1>
            <p class="admin-page-header__subtitle">Health articles published on the website.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn--primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            New Post
        </a>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Post</th>
                    <th>Status</th>
                    <th>Published</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr wire:key="post-{{ $record->id }}">
                        <td>
                            <span class="block table__title">{{ $record->title }}</span>
                            <span class="text-xs text-content-muted">/blog/{{ $record->slug }}</span>
                        </td>
                        <td>
                            <x-ui.badge :variant="$record->status->value === 'published' ? 'success' : 'muted'">
                                {{ $record->status->label() }}
                            </x-ui.badge>
                        </td>
                        <td>{{ $record->published_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="text-right">
                            <span class="inline-flex gap-1">
                                <a href="{{ route('blog.show', $record) }}" target="_blank"
                                    class="btn btn--ghost btn--icon" title="View"><x-ui.icon name="external-link" class="h-4 w-4" /></a>
                                <a href="{{ route('admin.posts.edit', $record) }}" class="btn btn--ghost btn--icon"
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
            <x-ui.empty-state icon="newspaper" title="No posts yet"
                description="Write your first health article." />
        @endif
    </div>

    <div class="mt-5">{{ $records->links() }}</div>
</div>
