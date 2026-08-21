<div class="topbar" x-data="{ mobileNav: false }">
    <div class="topbar__left">
        {{-- Mobile menu button + off-canvas nav --}}
        <button type="button" class="btn btn--outline btn--icon lg:hidden" x-on:click="mobileNav = !mobileNav"
            aria-label="Toggle navigation">
            <x-ui.icon name="menu" class="h-5 w-5" />
        </button>

        @if (isset($pageTitle))
            <span class="topbar__page">{{ $pageTitle }}</span>
        @endif
    </div>

    <div class="topbar__actions">
        <button type="button" x-data x-on:click="$dispatch('toggle-theme')" class="btn btn--ghost btn--icon"
            aria-label="Toggle dark mode">
            <x-ui.icon name="sun" class="hidden h-5 w-5 dark:block" />
            <x-ui.icon name="moon" class="h-5 w-5 dark:hidden" />
        </button>

        <div class="topbar__user">
            <span class="topbar__avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</span>
            <span class="topbar__user-name">{{ auth()->user()->name }}</span>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn--ghost btn--icon" aria-label="Log out">
                <x-ui.icon name="log-out" class="h-5 w-5" />
            </button>
        </form>
    </div>

    {{-- Mobile off-canvas navigation --}}
    <div x-show="mobileNav" x-cloak class="fixed inset-0 z-[70] lg:hidden">
        <div class="absolute inset-0 bg-black/55" x-on:click="mobileNav = false"></div>
        <nav class="sidebar sidebar--open !flex" style="display: flex;">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
                <span class="sidebar__brand-mark">+</span>
                <span class="block sidebar__brand-name">{{ \App\Models\Setting::get('site.name') }}</span>
            </a>
            <div class="sidebar__section flex-1 overflow-y-auto">
                <x-admin.navigation />
            </div>
        </nav>
    </div>
</div>
