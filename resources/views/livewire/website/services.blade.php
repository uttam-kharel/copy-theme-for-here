<div>
@if ($section)
    <x-ui.section-heading
        eyebrow="{{ $section->subheading }}"
        title="{{ $section->heading }}"
        subtitle="{{ $section->body }}" />
@else
    <x-ui.section-heading eyebrow="What we offer" title="Care Tailored To Every Need"
        subtitle="Preventive, diagnostic and therapeutic services under one roof." />
@endif

<div class="mx-auto max-w-7xl space-y-14 px-4 pb-20 sm:px-6">
    @foreach ($grouped as $groupName => $services)
        <section>
            <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-content-strong">
                <span class="h-px w-8 bg-primary-500"></span>
                {{ $groupName }}
            </h2>
            <div class="services-grid !mt-0">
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
        </section>
    @endforeach
</div>
</div>
