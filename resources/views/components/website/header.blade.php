@props(['title' => null])

<header x-data="{ scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })" class="site-header" :class="scrolled && 'site-header--scrolled'">
    {{-- Utility topbar --}}
    <div class="topbar-utility">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6">
            <div class="topbar-utility__inner w-full">
                <div class="topbar-utility__items">
                    <a class="topbar-utility__item" href="tel:{{ \App\Models\Setting::get('contact.phone') }}">
                        <x-ui.icon name="phone" class="h-3.5 w-3.5" />
                        {{ \App\Models\Setting::get('contact.phone') }}
                    </a>
                    <a class="topbar-utility__item" href="mailto:{{ \App\Models\Setting::get('contact.email') }}">
                        <x-ui.icon name="mail" class="h-3.5 w-3.5" />
                        {{ \App\Models\Setting::get('contact.email') }}
                    </a>
                </div>
                <span class="inline-flex items-center gap-2 font-medium">
                    <x-ui.icon name="clock" class="h-3.5 w-3.5" />
                    {{ \App\Models\Setting::get('contact.hours') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Main navigation --}}
    <nav class="navbar" aria-label="Main navigation" x-data="{ mobileOpen: false }" :class="scrolled && 'navbar--scrolled'">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="navbar__inner">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand__mark">+</span>
                    <span>
                        <span class="block brand__name">{{ \App\Models\Setting::get('site.name') }}</span>
                        <span class="block brand__tagline">{{ \App\Models\Setting::get('site.tagline') }}</span>
                    </span>
                </a>

                <x-website.navigation />

                <div class="navbar__actions">
                    <button type="button"
                        x-on:click="window.dispatchEvent(new CustomEvent('open-search'))"
                        class="btn btn--ghost btn--icon"
                        aria-label="Search">
                        <x-ui.icon name="search" class="h-5 w-5" />
                    </button>
                    <button type="button"
                        x-on:click="theme = theme === 'dark' ? 'light' : 'dark'"
                        class="btn btn--ghost btn--icon"
                        aria-label="Toggle dark mode">
                        <x-ui.icon name="sun" class="hidden h-5 w-5 dark:block" />
                        <x-ui.icon name="moon" class="h-5 w-5 dark:hidden" />
                    </button>
                    <a href="{{ route('contact') }}" class="btn btn--primary hidden sm:inline-flex">
                        {{ \App\Models\Setting::get('header.cta_label', 'Book Appointment') }}
                    </a>
                    <button type="button"
                        x-on:click="mobileOpen = !mobileOpen"
                        class="btn btn--outline btn--icon lg:hidden"
                        aria-label="Toggle menu"
                        x-bind:aria-expanded="mobileOpen">
                        <x-ui.icon name="menu" x-show="!mobileOpen" class="h-5 w-5" />
                        <x-ui.icon name="x" x-cloak x-show="mobileOpen" class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>

        <div
            x-show="mobileOpen" x-cloak
            x-on:click.outside="mobileOpen = false"
            class="lg:!flex border-t border-line bg-surface-raised lg:border-t-0 lg:bg-transparent">
            <div class="mobile-drawer mx-auto w-full max-w-7xl px-0 sm:px-6">
                @php
                    $mobileItems = \App\Models\Navigation::query()
                        ->visible()
                        ->topLevel()
                        ->forPosition('header')
                        ->ordered()
                        ->with(['children' => fn ($q) => $q->visible()->ordered()])
                        ->get();
                @endphp

                @foreach ($mobileItems as $item)
                    @if ($item->children->isEmpty())
                        <a href="{{ $item->resolvedUrl() }}"
                            class="mobile-drawer__link {{ request()->routeIs($item->route ?? '__none__') ? 'is-active' : '' }}">
                            @if ($item->icon)
                                <x-ui.icon :name="$item->icon" class="h-4 w-4" />
                            @endif
                            {{ $item->label }}
                        </a>
                    @else
                        <div x-data="{ open: false }" class="mobile-drawer__group">
                            <button type="button" x-on:click="open = !open"
                                class="mobile-drawer__link mobile-drawer__toggle">
                                @if ($item->icon)
                                    <x-ui.icon :name="$item->icon" class="h-4 w-4" />
                                @endif
                                {{ $item->label }}
                                <x-ui.icon name="chevron-down" class="h-4 w-4 ml-auto transition-transform"
                                    x-bind:class="open && 'rotate-180'" />
                            </button>
                            <div x-show="open" x-cloak class="mobile-drawer__children">
                                @foreach ($item->children as $child)
                                    <a href="{{ $child->resolvedUrl() }}"
                                        class="mobile-drawer__link mobile-drawer__child {{ request()->routeIs($child->route ?? '__none__') ? 'is-active' : '' }}">
                                        @if ($child->icon)
                                            <x-ui.icon :name="$child->icon" class="h-4 w-4" />
                                        @endif
                                        {{ $child->label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
                <a href="{{ route('contact') }}" class="btn btn--primary mt-3 sm:hidden">
                    {{ \App\Models\Setting::get('header.cta_label', 'Book Appointment') }}
                </a>
            </div>
        </div>
    </nav>
</header>
