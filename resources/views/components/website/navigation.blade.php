@php
    $items = \App\Models\Navigation::query()
        ->visible()
        ->topLevel()
        ->forPosition('header')
        ->ordered()
        ->with(['children' => fn ($q) => $q->visible()->ordered()])
        ->get();
@endphp

<nav class="nav-links" aria-label="Primary">
    @foreach ($items as $item)
        @if ($item->children->isEmpty())
            <a href="{{ $item->resolvedUrl() }}"
                class="nav-links__link {{ request()->routeIs($item->route ?? '__none__') ? 'is-active' : '' }}">
                @if ($item->icon)
                    <x-ui.icon :name="$item->icon" class="h-4 w-4" />
                @endif
                {{ $item->label }}
            </a>
        @else
            <div class="nav-dropdown" x-data="{ open: false }"
                x-on:mouseenter="open = true" x-on:mouseleave="open = false"
                x-on:focus.window="open = false">
                <button type="button" class="nav-links__link nav-dropdown__trigger"
                    x-on:click="open = !open" x-bind:aria-expanded="open">
                    @if ($item->icon)
                        <x-ui.icon :name="$item->icon" class="h-4 w-4" />
                    @endif
                    {{ $item->label }}
                    <x-ui.icon name="chevron-down" class="h-3.5 w-3.5 transition-transform" x-bind:class="open && 'rotate-180'" />
                </button>
                <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                    class="nav-dropdown__menu"
                    x-on:click.outside="open = false">
                    @foreach ($item->children as $child)
                        <a href="{{ $child->resolvedUrl() }}"
                            class="nav-dropdown__item {{ request()->routeIs($child->route ?? '__none__') ? 'is-active' : '' }}">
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
</nav>
