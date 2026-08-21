@php
    $unreadMessages = App\Models\Message::unread()->count();
@endphp

<div class="sidebar__section space-y-5 p-0">
    <div>
        <p class="sidebar__label">Overview</p>
        <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
            <x-ui.icon name="dashboard" class="h-4 w-4" />
            Dashboard
        </a>
    </div>

    <div>
        <p class="sidebar__label">Content</p>
        <a href="{{ route('admin.pages') }}" class="sidebar__link {{ request()->routeIs('admin.pages') ? 'is-active' : '' }}">
            <x-ui.icon name="layers" class="h-4 w-4" />
            Page Builder
        </a>
        <a href="{{ route('admin.departments.index') }}" class="sidebar__link {{ request()->routeIs('admin.departments.*') ? 'is-active' : '' }}">
            <x-ui.icon name="briefcase" class="h-4 w-4" />
            Departments
        </a>
        <a href="{{ route('admin.navigations.index') }}" class="sidebar__link {{ request()->routeIs('admin.navigations.*') ? 'is-active' : '' }}">
            <x-ui.icon name="layers" class="h-4 w-4" />
            Navigation
        </a>
        <a href="{{ route('admin.services.index') }}" class="sidebar__link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
            <x-ui.icon name="clipboard-check" class="h-4 w-4" />
            Services
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="sidebar__link {{ request()->routeIs('admin.doctors.*') ? 'is-active' : '' }}">
            <x-ui.icon name="stethoscope" class="h-4 w-4" />
            Doctors
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="sidebar__link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}">
            <x-ui.icon name="quote" class="h-4 w-4" />
            Testimonials
        </a>
        <a href="{{ route('admin.posts.index') }}" class="sidebar__link {{ request()->routeIs('admin.posts.*') ? 'is-active' : '' }}">
            <x-ui.icon name="newspaper" class="h-4 w-4" />
            Blog Posts
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="sidebar__link {{ request()->routeIs('admin.notifications.*') ? 'is-active' : '' }}">
            <x-ui.icon name="bell" class="h-4 w-4" />
            Notifications
        </a>
        <a href="{{ route('admin.careers.index') }}" class="sidebar__link {{ request()->routeIs('admin.careers.*') ? 'is-active' : '' }}">
            <x-ui.icon name="briefcase" class="h-4 w-4" />
            Careers
        </a>
        <a href="{{ route('admin.packages.index') }}" class="sidebar__link {{ request()->routeIs('admin.packages.*') ? 'is-active' : '' }}">
            <x-ui.icon name="heart" class="h-4 w-4" />
            Packages
        </a>
    </div>

    <div>
        <p class="sidebar__label">Site</p>
        <a href="{{ route('admin.media.index') }}" class="sidebar__link {{ request()->routeIs('admin.media.*') ? 'is-active' : '' }}">
            <x-ui.icon name="image" class="h-4 w-4" />
            Media Library
        </a>
        <a href="{{ route('admin.messages.index') }}" class="sidebar__link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">
            <x-ui.icon name="inbox" class="h-4 w-4" />
            Messages
            @if ($unreadMessages > 0)
                <span class="sidebar__badge">{{ $unreadMessages }}</span>
            @endif
        </a>
        <a href="{{ route('admin.settings') }}" class="sidebar__link {{ request()->routeIs('admin.settings') ? 'is-active' : '' }}">
            <x-ui.icon name="settings" class="h-4 w-4" />
            Settings
        </a>
    </div>
</div>
