<div>
@if ($section)
    <x-ui.section-heading
        eyebrow="{{ $section->subheading }}"
        title="{{ $section->heading }}"
        subtitle="{{ $section->body }}" />
@else
    <x-ui.section-heading eyebrow="Our specialities" title="Centres Of Excellence"
        subtitle="Super-specialist-led departments working together for complete, coordinated care." />
@endif

<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    <div class="departments-grid !mt-0">
        @foreach ($departments as $department)
            <a href="{{ route('departments.show', $department) }}" class="card card--interactive department-card">
                <span class="department-card__icon">
                    <x-ui.icon :name="$department->icon" class="h-7 w-7" />
                </span>
                <h2 class="department-card__name">{{ $department->name }}</h2>
                <p class="department-card__tagline">{{ $department->tagline }}</p>
                <p class="mt-3 text-sm text-content-muted">{{ $department->description }}</p>
                <div class="mt-4 flex gap-2">
                    <span class="badge badge--primary">{{ $department->doctors_count }} {{ \App\Models\Setting::get('departments.badge_doctors', 'doctors') }}</span>
                    <span class="badge badge--muted">{{ $department->services_count }} {{ \App\Models\Setting::get('departments.badge_services', 'services') }}</span>
                </div>
            </a>
        @endforeach
    </div>
</div>
</div>
