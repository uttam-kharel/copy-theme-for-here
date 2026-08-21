<x-layouts.app>
    <div class="admin-shell">
        <x-admin.sidebar />

        <div class="admin-main">
            <x-admin.topbar :page-title="$pageTitle ?? null" />

            <main id="main-content" class="admin-content">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.app>
