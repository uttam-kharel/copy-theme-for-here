<section class="section section--muted">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        <div class="doctors-grid">
            @foreach ($doctors as $doctor)
                <a href="{{ route('doctors.show', $doctor) }}" class="card card--interactive doctor-card">
                    <div class="doctor-card__photo">
                        @if ($doctor->photo)
                            <img src="{{ Storage::url($doctor->photo) }}" alt="{{ $doctor->name }}"
                                loading="lazy" />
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

        @php
            $viewAll = $section->content('view_all', ['label' => 'Meet All Doctors', 'url' => '/doctors']);
        @endphp
        <div class="mt-10 text-center">
            <a href="{{ url($viewAll['url']) }}" class="btn btn--outline">
                {{ $viewAll['label'] }}
                <x-ui.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
