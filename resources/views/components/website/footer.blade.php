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
                <h3 class="footer__heading">Quick Links</h3>
                <div class="footer__links">
                    @foreach ([
                        'Departments' => 'departments',
                        'Services' => 'services',
                        'Doctors' => 'doctors',
                        'Blog' => 'blog.index',
                        'Contact' => 'contact',
                    ] as $label => $route)
                        <a href="{{ route($route) }}" class="footer__link">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="footer__heading">For Patients</h3>
                <div class="footer__links">
                    <a href="{{ route('contact') }}" class="footer__link">Book an Appointment</a>
                    <a href="{{ route('services') }}" class="footer__link">Health Check-ups</a>
                    <a href="{{ route('doctors') }}" class="footer__link">Find a Doctor</a>
                    <a href="{{ route('blog.index') }}" class="footer__link">Health Blog</a>
                </div>
            </div>

            <div>
                <h3 class="footer__heading">Contact</h3>
                <p class="footer__contact-item">
                    <x-ui.icon name="map-pin" class="h-4.5 w-4.5" />
                    {{ \App\Models\Setting::get('contact.address') }}
                </p>
                <p class="footer__contact-item">
                    <x-ui.icon name="phone" class="h-4.5 w-4.5" />
                    <span>
                        {{ \App\Models\Setting::get('contact.phone') }}<br />
                        Emergency: {{ \App\Models\Setting::get('contact.emergency') }}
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
