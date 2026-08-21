@php
    $badge = $section->content('badge');
    $primaryCta = $section->content('primary_cta', ['label' => 'Book an Appointment', 'url' => '/contact']);
    $secondaryCta = $section->content('secondary_cta', ['label' => 'Explore Services', 'url' => '/services']);
    $highlights = $section->content('highlights', []);
@endphp

<section class="hero">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="hero__inner">
            <div>
                @if ($badge)
                    <span class="section-head__eyebrow hero__badge">
                        <x-ui.icon name="shield-check" class="h-4 w-4" />
                        {{ $badge }}
                    </span>
                @endif

                <h1 class="hero__title">{{ $section->heading }}</h1>
                <p class="hero__subtitle">{{ $section->subheading }}</p>

                <div class="hero__actions">
                    <a href="{{ url($primaryCta['url']) }}" class="btn btn--primary btn--lg">
                        {{ $primaryCta['label'] }}
                        <x-ui.icon name="arrow-right" class="h-4.5 w-4.5" />
                    </a>
                    <a href="{{ url($secondaryCta['url']) }}" class="btn btn--outline btn--lg">
                        {{ $secondaryCta['label'] }}
                    </a>
                </div>

                @if (count($highlights))
                    <ul class="hero__highlights list-none p-0">
                        @foreach ($highlights as $highlight)
                            <li class="hero__highlight">
                                <x-ui.icon name="check-circle" class="h-4.5 w-4.5" />
                                {{ $highlight }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="hero__media">
                <img src="{{ \App\Models\Setting::get('images.hero') }}" alt="{{ \App\Models\Setting::get('site.name') }}"
                    class="hero__image" width="640" height="480" />

                <div class="hero__float-card hero__float-card--emergency">
                    <span class="hero__float-icon" style="background-color: #dc2626;">
                        <x-ui.icon name="ambulance" class="h-5 w-5" />
                    </span>
                    <span>
                        <span class="block hero__float-title">24×7 Emergency</span>
                        <span class="block hero__float-sub">{{ \App\Models\Setting::get('contact.emergency') }}</span>
                    </span>
                </div>

                <div class="hero__float-card hero__float-card--rating">
                    <span class="hero__float-icon" style="background-color: var(--color-accent-500);">
                        <x-ui.icon name="star" class="h-5 w-5" />
                    </span>
                    <span>
                        <span class="block hero__float-title">4.9 / 5 Rating</span>
                        <span class="block hero__float-sub">50,000+ happy patients</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
