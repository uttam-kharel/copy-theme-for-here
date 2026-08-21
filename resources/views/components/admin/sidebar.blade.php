<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
        <span class="sidebar__brand-mark">+</span>
        <span>
            <span class="block sidebar__brand-name">{{ \App\Models\Setting::get('site.name') }}</span>
            <span class="text-xs text-white/50">CMS Control Panel</span>
        </span>
    </a>

    <div class="sidebar__section flex-1">
        <x-admin.navigation />
    </div>

    <div class="sidebar__footer">
        <a href="{{ route('home') }}" target="_blank"
            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-white/60 transition hover:bg-white/5 hover:text-white">
            <x-ui.icon name="external-link" class="h-4 w-4" />
            View Website
        </a>
    </div>
</aside>
