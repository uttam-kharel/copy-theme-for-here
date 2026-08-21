@props(['title' => null])

<header>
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
    <nav class="navbar" aria-label="Main navigation">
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
                        x-on:click="theme = theme === 'dark' ? 'light' : 'dark'"
                        class="btn btn--ghost btn--icon"
                        aria-label="Toggle dark mode">
                        <x-ui.icon name="sun" class="hidden h-5 w-5 dark:block" />
                        <x-ui.icon name="moon" class="h-5 w-5 dark:hidden" />
                    </button>
                    <a href="{{ route('contact') }}" class="btn btn--primary hidden sm:inline-flex">
                        Book Appointment
                    </a>
                    <button type="button"
                        x-data="{ open: false }"
                        x-on:click="open = !open"
                        class="btn btn--outline btn--icon lg:hidden"
                        aria-label="Toggle menu"
                        x-bind:aria-expanded="open">
                        <x-ui.icon name="menu" x-show="!open" class="h-5 w-5" />
                        <x-ui.icon name="x" x-cloak x-show="open" class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>

        <div
            x-data="{ open: false }"
            x-on:click.outside="open = false"
            x-bind:class="open ? '' : 'hidden'"
            class="lg:!flex hidden border-t border-line bg-surface-raised lg:border-t-0 lg:bg-transparent">
            <div class="mobile-drawer mx-auto w-full max-w-7xl px-0 sm:px-6">
                @foreach ([
                    'Home' => 'home',
                    'Departments' => 'departments',
                    'Services' => 'services',
                    'Doctors' => 'doctors',
                    'Blog' => 'blog.index',
                    'Contact' => 'contact',
                ] as $label => $route)
                    <a href="{{ route($route) }}"
                        class="mobile-drawer__link {{ request()->routeIs($route) || ($route === 'home' && request()->routeIs('index')) ? 'is-active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <a href="{{ route('contact') }}" class="btn btn--primary mt-3 sm:hidden">Book Appointment</a>
            </div>
        </div>
    </nav>
</header>
