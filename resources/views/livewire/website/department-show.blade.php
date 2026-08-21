<div>
    {{-- Department Hero --}}
    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <a href="{{ route('departments') }}"
                class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-content-muted hover:text-content-strong">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                {{ \App\Models\Setting::get('departments.back_label', 'All Departments') }}
            </a>

            <div class="dept-hero">
                <div class="dept-hero__icon">
                    <x-ui.icon :name="$department->icon" class="h-10 w-10" />
                </div>
                <div>
                    <h1 class="text-3xl sm:text-4xl">{{ $department->name }}</h1>
                    @if ($department->tagline)
                        <p class="mt-2 text-lg text-content-muted">{{ $department->tagline }}</p>
                    @endif
                    @if ($department->description)
                        <p class="mt-4 max-w-2xl text-content">{{ $department->description }}</p>
                    @endif
                    <div class="mt-4 flex gap-3">
                        <span class="badge badge--primary">{{ $doctors->count() }} {{ \App\Models\Setting::get('departments.doctors_badge', 'Doctors') }}</span>
                        <span class="badge badge--muted">{{ $services->count() }} {{ \App\Models\Setting::get('departments.services_badge', 'Services') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services in this department --}}
    @if ($services->isNotEmpty())
        <section class="section section--muted">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="section-head">
                    <span class="section-head__eyebrow">{{ \App\Models\Setting::get('departments.services_eyebrow', 'What we offer') }}</span>
                    <h2 class="section-head__title">{{ \App\Models\Setting::get('departments.services_heading', 'Services in') }} {{ $department->name }}</h2>
                </div>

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
            </div>
        </section>
    @endif

    {{-- Doctors in this department --}}
    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="section-head">
                <span class="section-head__eyebrow">{{ \App\Models\Setting::get('departments.doctors_eyebrow', 'Our team') }}</span>
                <h2 class="section-head__title">{{ \App\Models\Setting::get('departments.doctors_heading', 'Doctors in') }} {{ $department->name }}</h2>
                <p class="section-head__subtitle">{{ \App\Models\Setting::get('departments.doctors_subtitle', 'Specialists dedicated to') }} {{ strtolower($department->name) }} {{ \App\Models\Setting::get('departments.doctors_subtitle_suffix', 'care.') }}</p>
            </div>

            @if ($doctors->isEmpty())
                <x-ui.empty-state icon="stethoscope" title="{{ \App\Models\Setting::get('departments.empty_doctors_title', 'No doctors listed') }}"
                    description="{{ \App\Models\Setting::get('departments.empty_doctors_desc', 'Check back soon — our team is growing.') }}" />
            @else
                <div class="doctors-grid !mt-0">
                    @foreach ($doctors as $doctor)
                        <a href="{{ route('doctors.show', $doctor) }}" class="card card--interactive doctor-card">
                            <div class="doctor-card__photo">
                                @if ($doctor->photo)
                                    <img src="{{ Storage::url($doctor->photo) }}" alt="{{ $doctor->name }}" loading="lazy" />
                                @else
                                    <span class="doctor-card__initials">
                                        {{ collect(explode(' ', str_replace('Dr.', '', $doctor->name)))->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}
                                    </span>
                                @endif
                            </div>
                            <div class="doctor-card__body">
                                <h3 class="doctor-card__name">{{ $doctor->name }}</h3>
                                <p class="doctor-card__designation">{{ $doctor->designation }}</p>
                                @if ($doctor->qualification)
                                    <p class="doctor-card__qualification">{{ $doctor->qualification }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
