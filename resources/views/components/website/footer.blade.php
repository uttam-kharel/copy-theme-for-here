@php
    // Quick Links: items that appear in both header and footer
    $footerQuickLinks = \App\Models\Navigation::query()
        ->visible()
        ->topLevel()
        ->where('position', 'both')
        ->ordered()
        ->get();

    // For Patients: footer-only items
    $footerPatients = \App\Models\Navigation::query()
        ->visible()
        ->topLevel()
        ->where('position', 'footer')
        ->ordered()
        ->get();
@endphp

<footer class="footer">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="footer__grid">
            <div>
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand__mark">+</span>
                    <span>
                        <span class="block brand__name">{{ \App\Models\Setting::get('site.name') }}</span>
                        <span class="block brand__tagline">{{ \App\Models\Setting::get('site.tagline') }}</span>
                    </span>
                </a>
                <p class="footer__about">{{ \App\Models\Setting::get('footer.about') }}</p>
                <div class="footer__socials">
                    @if ($facebook = \App\Models\Setting::get('social.facebook'))
                        <a href="{{ $facebook }}" class="footer__social" aria-label="Facebook" rel="noopener">
                            <x-ui.icon name="facebook" class="h-4.5 w-4.5" />
                        </a>
                    @endif
                    @if ($instagram = \App\Models\Setting::get('social.instagram'))
                        <a href="{{ $instagram }}" class="footer__social" aria-label="Instagram" rel="noopener">
                            <x-ui.icon name="instagram" class="h-4.5 w-4.5" />
                        </a>
                    @endif
                    @if ($twitter = \App\Models\Setting::get('social.twitter'))
                        <a href="{{ $twitter }}" class="footer__social" aria-label="X (Twitter)" rel="noopener">
                            <x-ui.icon name="twitter" class="h-4.5 w-4.5" />
                        </a>
                    @endif
                    @if ($youtube = \App\Models\Setting::get('social.youtube'))
                        <a href="{{ $youtube }}" class="footer__social" aria-label="YouTube" rel="noopener">
                            <x-ui.icon name="youtube" class="h-4.5 w-4.5" />
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="footer__heading">{{ \App\Models\Setting::get('footer.quick_links_heading', 'Quick Links') }}</h3>
                <div class="footer__links">
                    @foreach ($footerQuickLinks as $link)
                        <a href="{{ $link->resolvedUrl() }}" class="footer__link">
                            @if ($link->icon)
                                <x-ui.icon :name="$link->icon" class="h-4 w-4" />
                            @endif
                            {{ $link->label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="footer__heading">{{ \App\Models\Setting::get('footer.patients_heading', 'For Patients') }}</h3>
                <div class="footer__links">
                    @foreach ($footerPatients as $link)
                        <a href="{{ $link->resolvedUrl() }}" class="footer__link">
                            @if ($link->icon)
                                <x-ui.icon :name="$link->icon" class="h-4 w-4" />
                            @endif
                            {{ $link->label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="footer__heading">{{ \App\Models\Setting::get('footer.contact_heading', 'Contact') }}</h3>
                <p class="footer__contact-item">
                    <x-ui.icon name="map-pin" class="h-4.5 w-4.5" />
                    {{ \App\Models\Setting::get('contact.address') }}
                </p>
                <p class="footer__contact-item">
                    <x-ui.icon name="phone" class="h-4.5 w-4.5" />
                    <span>
                        {{ \App\Models\Setting::get('contact.phone') }}<br />
                        {{ \App\Models\Setting::get('footer.emergency_prefix', 'Emergency:') }} {{ \App\Models\Setting::get('contact.emergency') }}
                    </span>
                </p>
                <p class="footer__contact-item">
                    <x-ui.icon name="mail" class="h-4.5 w-4.5" />
                    {{ \App\Models\Setting::get('contact.email') }}
                </p>
            </div>
        </div>

        <div class="footer__bottom">
            {{ str_replace(':year', now()->year, \App\Models\Setting::get('footer.copyright')) }}
        </div>
    </div>
</footer>
