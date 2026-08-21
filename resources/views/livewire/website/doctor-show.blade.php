<div>
    {{-- Doctor Profile --}}
    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <a href="{{ route('doctors') }}"
                class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-content-muted hover:text-content-strong">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                {{ \App\Models\Setting::get('doctors.back_label', 'All Doctors') }}
            </a>

            <div class="doctor-profile">
                <div class="doctor-profile__photo">
                    @if ($doctor->photo)
                        <img src="{{ Storage::url($doctor->photo) }}" alt="{{ $doctor->name }}" />
                    @else
                        <span class="doctor-profile__initials">
                            {{ collect(explode(' ', str_replace('Dr.', '', $doctor->name)))->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}
                        </span>
                    @endif
                </div>

                <div class="doctor-profile__info">
                    <h1 class="text-3xl sm:text-4xl">{{ $doctor->name }}</h1>
                    <p class="mt-2 text-lg text-primary-700 dark:text-primary-300 font-medium">{{ $doctor->designation }}</p>

                    @if ($doctor->qualification)
                        <p class="mt-2 text-content-muted">{{ $doctor->qualification }}</p>
                    @endif

                    @if ($doctor->department)
                        <a href="{{ route('departments.show', $doctor->department) }}"
                            class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-content-muted hover:text-content-strong">
                            <x-ui.icon :name="$doctor->department->icon" class="h-4 w-4" />
                            {{ $doctor->department->name }}
                        </a>
                    @endif

                    {{-- Quick Stats Row --}}
                    <div class="doctor-profile__stats">
                        @if ($doctor->experience_years)
                            <div class="doctor-profile__stat">
                                <x-ui.icon name="clock" class="h-5 w-5" />
                                <div>
                                    <span class="doctor-profile__stat-value">{{ $doctor->experience_years }}+</span>
                                    <span class="doctor-profile__stat-label">{{ \App\Models\Setting::get('doctors.experience_label', 'Years Experience') }}</span>
                                </div>
                            </div>
                        @endif
                        @if ($doctor->opd_times)
                            <div class="doctor-profile__stat">
                                <x-ui.icon name="calendar" class="h-5 w-5" />
                                <div>
                                    <span class="doctor-profile__stat-value">{{ \App\Models\Setting::get('doctors.opd_label', 'OPD') }}</span>
                                    <span class="doctor-profile__stat-label">{{ $doctor->opd_times }}</span>
                                </div>
                            </div>
                        @endif
                        @if ($doctor->languages)
                            <div class="doctor-profile__stat">
                                <x-ui.icon name="info" class="h-5 w-5" />
                                <div>
                                    <span class="doctor-profile__stat-value">{{ \App\Models\Setting::get('doctors.languages_label', 'Languages') }}</span>
                                    <span class="doctor-profile__stat-label">{{ $doctor->languages }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($doctor->bio)
                        <div class="doctor-profile__section">
                            <h2 class="doctor-profile__section-title">{{ \App\Models\Setting::get('doctors.about_label', 'About') }}</h2>
                            <p class="text-content leading-relaxed">{{ $doctor->bio }}</p>
                        </div>
                    @endif

                    @if ($doctor->education)
                        <div class="doctor-profile__section">
                            <h2 class="doctor-profile__section-title">{{ \App\Models\Setting::get('doctors.education_label', 'Education') }}</h2>
                            <p class="text-content leading-relaxed">{{ $doctor->education }}</p>
                        </div>
                    @endif

                    @if ($doctor->achievements)
                        <div class="doctor-profile__section">
                            <h2 class="doctor-profile__section-title">{{ \App\Models\Setting::get('doctors.achievements_label', 'Achievements & Awards') }}</h2>
                            <p class="text-content leading-relaxed">{{ $doctor->achievements }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Related Doctors --}}
    @if ($related->isNotEmpty())
        <section class="section section--muted">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="section-head">
                    <span class="section-head__eyebrow">{{ \App\Models\Setting::get('doctors.related_eyebrow', 'More in') }} {{ $doctor->department->name }}</span>
                    <h2 class="section-head__title">{{ \App\Models\Setting::get('doctors.related_title', 'Colleagues') }}</h2>
                </div>

                <div class="doctors-grid !mt-0">
                    @foreach ($related as $doc)
                        <a href="{{ route('doctors.show', $doc) }}" class="card card--interactive doctor-card">
                            <div class="doctor-card__photo">
                                @if ($doc->photo)
                                    <img src="{{ Storage::url($doc->photo) }}" alt="{{ $doc->name }}" loading="lazy" />
                                @else
                                    <span class="doctor-card__initials">
                                        {{ collect(explode(' ', str_replace('Dr.', '', $doc->name)))->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}
                                    </span>
                                @endif
                            </div>
                            <div class="doctor-card__body">
                                <h3 class="doctor-card__name">{{ $doc->name }}</h3>
                                <p class="doctor-card__designation">{{ $doc->designation }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
