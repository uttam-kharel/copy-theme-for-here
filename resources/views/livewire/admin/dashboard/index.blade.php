<div>
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Welcome back, {{ auth()->user()->name }} 👋</h1>
            <p class="admin-page-header__subtitle">Here’s what’s happening with your hospital website.</p>
        </div>
        <a href="{{ route('admin.pages') }}" class="btn btn--primary">
            <x-ui.icon name="layers" class="h-4 w-4" />
            Manage Homepage
        </a>
    </div>

    <div class="stat-grid">
        @foreach ([
            ['label' => 'Departments', 'value' => $counts['departments'], 'icon' => 'briefcase', 'route' => 'admin.departments.index', 'color' => '#0e7c7b'],
            ['label' => 'Services', 'value' => $counts['services'], 'icon' => 'clipboard-check', 'route' => 'admin.services.index', 'color' => '#046095'],
            ['label' => 'Doctors', 'value' => $counts['doctors'], 'icon' => 'stethoscope', 'route' => 'admin.doctors.index', 'color' => '#7c3aed'],
            ['label' => 'Unread Messages', 'value' => $counts['messages'], 'icon' => 'inbox', 'route' => 'admin.messages.index', 'color' => '#d98701'],
        ] as $stat)
            <a href="{{ route($stat['route']) }}" class="card card--interactive stat-card">
                <span class="stat-card__icon" style="background-color: {{ $stat['color'] }}1a; color: {{ $stat['color'] }};">
                    <x-ui.icon :name="$stat['icon']" class="h-5 w-5" />
                </span>
                <span class="stat-card__value">{{ $stat['value'] }}</span>
                <span class="stat-card__label">{{ $stat['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="dash-grid">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="font-semibold text-content-strong">Recent Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm font-medium text-primary-700 dark:text-primary-300">
                    View all
                </a>
            </div>

            @if ($recentMessages->isEmpty())
                <x-ui.empty-state icon="inbox" title="No messages yet"
                    description="Contact form submissions will appear here." />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($recentMessages as $message)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="topbar__avatar !bg-primary-100 !text-primary-700 dark:!bg-primary-950 dark:!text-primary-300">
                                {{ substr($message->name, 0, 1) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-content-strong">
                                    {{ $message->name }}
                                    @unless ($message->is_read)
                                        <span class="badge badge--primary ml-1">New</span>
                                    @endunless
                                </p>
                                <p class="truncate text-xs text-content-muted">{{ $message->subject ?? $message->email }}</p>
                            </div>
                            <span class="shrink-0 text-xs text-content-muted">{{ $message->created_at->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card p-5">
            <h2 class="mb-4 font-semibold text-content-strong">Quick Actions</h2>
            <div class="-mx-2 divide-y divide-line">
                @foreach ([
                    ['label' => 'Edit homepage sections & order', 'icon' => 'layers', 'route' => 'admin.pages'],
                    ['label' => 'Update hospital settings', 'icon' => 'settings', 'route' => 'admin.settings'],
                    ['label' => 'Add a new doctor', 'icon' => 'plus', 'route' => 'admin.doctors.create'],
                    ['label' => 'Write a blog post', 'icon' => 'newspaper', 'route' => 'admin.posts.create'],
                    ['label' => 'Upload media', 'icon' => 'upload', 'route' => 'admin.media.index'],
                ] as $item)
                    <a href="{{ route($item['route']) }}" class="quick-link rounded-lg">
                        <span class="quick-link__icon"><x-ui.icon :name="$item['icon']" class="h-5 w-5" /></span>
                        <span class="text-sm font-medium text-content-strong">{{ $item['label'] }}</span>
                        <x-ui.icon name="chevron-right" class="ml-auto h-4 w-4 text-content-muted" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
