<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        <div class="services-grid">
            @foreach ($services as $service)
                <article class="card card--interactive service-card">
                    <span class="service-card__icon">
                        <x-ui.icon :name="$service->icon" class="h-6 w-6" />
                    </span>
                    <h3 class="service-card__title">{{ $service->title }}</h3>
                    <p class="service-card__text">{{ $service->description }}</p>
                </article>
            @endforeach
        </div>

        @php
            $viewAll = $section->content('view_all', ['label' => 'View All Services', 'url' => '/services']);
        @endphp
        <div class="mt-10 text-center">
            <a href="{{ url($viewAll['url']) }}" class="btn btn--outline">
                {{ $viewAll['label'] }}
                <x-ui.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
