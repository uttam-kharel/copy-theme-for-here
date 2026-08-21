@php
    $bullets = $section->content('bullets', []);
    $badge = $section->content('badge', ['value' => '25+', 'label' => 'Years of Excellence']);
    $cta = $section->content('cta', ['label' => 'Book an Appointment', 'url' => '/contact']);
@endphp

<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="about__grid">
            <div class="about__media">
                <img src="{{ $section->content('image') ?? \App\Models\Setting::get('images.about') }}" alt="About {{ \App\Models\Setting::get('site.name') }}"
                    class="about__image" width="640" height="520" loading="lazy" />
                <div class="about__badge">
                    <p class="about__badge-value">{{ $badge['value'] }}</p>
                    <p class="about__badge-label">{{ $badge['label'] }}</p>
                </div>
            </div>

            <div>
                <span class="section-head__eyebrow">{{ $section->subheading }}</span>
                <h2 class="mt-4 text-3xl sm:text-4xl">{{ $section->heading }}</h2>
                <p class="about__body">{{ $section->body }}</p>

                <ul class="about__bullets list-none p-0">
                    @foreach ($bullets as $bullet)
                        <li class="about__bullet">
                            <x-ui.icon name="check-circle" class="h-5 w-5" />
                            {{ $bullet }}
                        </li>
                    @endforeach
                </ul>

                <a href="{{ url($cta['url']) }}" class="btn btn--primary mt-8">
                    {{ $cta['label'] }}
                    <x-ui.icon name="arrow-right" class="h-4.5 w-4.5" />
                </a>
            </div>
        </div>
    </div>
</section>
