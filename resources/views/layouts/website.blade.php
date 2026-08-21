<x-layouts.app>
    <x-website.header />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-website.footer />
</x-layouts.app>
