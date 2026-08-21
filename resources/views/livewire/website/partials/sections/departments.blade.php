<section class="section section--muted">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        <div class="departments-grid">
            @foreach ($departments as $department)
                <a href="{{ route('departments.show', $department) }}" class="card card--interactive department-card">
                    <span class="department-card__icon">
                        <x-ui.icon :name="$department->icon" class="h-7 w-7" />
                    </span>
                    <h3 class="department-card__name">{{ $department->name }}</h3>
                    <p class="department-card__tagline">{{ $department->tagline }}</p>
                </a>
            @endforeach
        </div>

        @php
            $viewAll = $section->content('view_all', ['label' => 'View All Departments', 'url' => '/departments']);
        @endphp
        <div class="mt-10 text-center">
            <a href="{{ url($viewAll['url']) }}" class="btn btn--outline">
                {{ $viewAll['label'] }}
                <x-ui.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
