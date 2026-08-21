{{-- ═══════════════════════════════════════════════════════════════════
    SHARED WEBSITE UI KIT — Scroll-to-top, Cookie Consent,
    Emergency Banner, Breadcrumbs, Print & Share
    ═══════════════════════════════════════════════════════════════════ --}}

{{-- 1. SCROLL-TO-TOP BUTTON --}}
<div x-data="{ show: false }" x-on:scroll.window="show = window.scrollY > 400"
    x-show="show" x-cloak x-transition
    class="fixed bottom-6 right-6 z-50">
    <button type="button" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-600 text-white shadow-lg transition hover:bg-primary-700 hover:shadow-xl">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
    </button>
</div>

{{-- 2. COOKIE CONSENT BANNER --}}
@if (\App\Models\Setting::get('ui.cookie_consent_enabled', '1'))
<div x-data="cookieConsent()" x-init="init()" x-cloak
    x-show="show" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
    class="fixed inset-x-0 bottom-0 z-[150] border-t border-gray-200 bg-white p-4 shadow-2xl dark:border-gray-800 dark:bg-gray-900 sm:p-6">
    <div class="mx-auto flex max-w-7xl flex-col items-center gap-4 sm:flex-row sm:justify-between">
        <div class="flex items-start gap-3 text-center sm:text-left">
            <span class="mt-0.5 text-2xl">🍪</span>
            <div>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">We use cookies</p>
                <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">{{ \App\Models\Setting::get('ui.cookie_consent_text', 'This website uses cookies to ensure you get the best experience on our website.') }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="button" x-on:click="decline()" class="rounded-lg border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">
                Decline
            </button>
            <button type="button" x-on:click="accept()" class="rounded-lg bg-primary-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-primary-700">
                Accept All
            </button>
        </div>
    </div>
</div>
@endif

{{-- 3. EMERGENCY TOP BANNER --}}
@if (\App\Models\Setting::get('ui.emergency_banner_enabled', '0'))
<div x-data="{ closed: false }" x-show="!closed" x-cloak
    class="relative z-50 bg-red-600 px-4 py-2.5 text-center text-sm font-medium text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-center gap-2">
        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-white/20 text-xs">🚨</span>
        <span>{{ \App\Models\Setting::get('ui.emergency_banner_text', 'Emergency Services Available 24/7 — Call +91 98765 43211') }}</span>
        <a href="tel:{{ \App\Models\Setting::get('contact.emergency') }}" class="ml-2 rounded bg-white/20 px-2 py-0.5 text-xs font-bold transition hover:bg-white/30">Call Now</a>
    </div>
    <button type="button" x-on:click="closed = true" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/80 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
    </button>
</div>
@endif

{{-- 4. WHATSAPP FLOATING BUTTON --}}
@if (\App\Models\Setting::get('ui.whatsapp_enabled', '0'))
<a href="https://wa.me/{{ \App\Models\Setting::get('ui.whatsapp_number', '919876543210') }}?text={{ urlencode(\App\Models\Setting::get('ui.whatsapp_message', 'Hi, I would like to know more about your services.')) }}"
    target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
    class="fixed bottom-6 left-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-green-500 text-white shadow-lg transition hover:bg-green-600 hover:shadow-xl">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
</a>
@endif

{{-- 5. FLOATING QUICK-ACTION BUTTONS --}}
<div x-data="{ open: false }" class="fixed bottom-24 left-6 z-40 flex flex-col items-start gap-2"
    x-show="open" x-cloak x-transition>
    <a href="{{ route('careers') }}"
        class="flex items-center gap-2 rounded-full bg-purple-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg transition hover:bg-purple-700">
        💼 Careers
    </a>
    <a href="{{ route('packages') }}"
        class="flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg transition hover:bg-blue-700">
        📦 Packages
    </a>
    <a href="{{ route('contact') }}"
        class="flex items-center gap-2 rounded-full bg-primary-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg transition hover:bg-primary-700">
        ✉️ Contact
    </a>
</div>
<button type="button" x-on:click="open = !open"
    class="fixed bottom-24 left-6 z-50 flex h-12 w-12 items-center justify-center rounded-full bg-primary-700 text-white shadow-lg transition hover:bg-primary-800"
    :class="open ? 'rotate-45' : ''" style="z-index: 51;">
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
</button>

{{-- 6. PAGE VIEWS COUNTER --}}
@php
    $pageViews = \App\Models\Setting::get('stats.page_views', '0');
    \App\Models\Setting::set('stats.page_views', (int) $pageViews + 1);
@endphp

{{-- 7. PRINT & SHARE BAR (on blog posts) --}}
@stack('page-actions')

{{-- 8. TEXT SIZE & CONTRAST CONTROLS --}}
<div x-data="{ fontSize: 100, highContrast: false }" x-cloak
    x-init="
        fontSize = parseInt(localStorage.getItem('fontSize') || '100');
        highContrast = localStorage.getItem('highContrast') === 'true';
        document.documentElement.style.fontSize = fontSize + '%';
        if (highContrast) document.documentElement.classList.add('high-contrast');
    "
    class="fixed left-6 top-1/2 z-40 -translate-y-1/2">
    <div x-show="false" x-effect="document.documentElement.style.fontSize = fontSize + '%'; localStorage.setItem('fontSize', fontSize);"></div>
    <div x-show="false" x-effect="if(highContrast) document.documentElement.classList.add('high-contrast'); else document.documentElement.classList.remove('high-contrast'); localStorage.setItem('highContrast', highContrast);"></div>
</div>
