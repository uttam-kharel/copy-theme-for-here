<div>
@if ($section)
    <x-ui.section-heading
        eyebrow="{{ $section->subheading }}"
        title="{{ $section->heading }}"
        subtitle="{{ $section->body }}" />
@else
    <x-ui.section-heading eyebrow="Our team" title="Meet Our Specialists"
        subtitle="Internationally trained doctors who treat patients, not just conditions." />
@endif

<div class="mx-auto mb-10 flex max-w-7xl flex-wrap justify-center gap-2 px-4 sm:px-6">
    <button wire:click="$set('department', null)"
        class="btn btn--sm {{ $department === null ? 'btn--primary' : 'btn--outline' }}">
        {{ \App\Models\Setting::get('doctors.filter_all', 'All') }}
    </button>
    @foreach ($departments as $departmentOption)
        <button wire:click="$set('department', {{ $departmentOption->id }})"
            class="btn btn--sm {{ $department === $departmentOption->id ? 'btn--primary' : 'btn--outline' }}">
            {{ $departmentOption->name }}
        </button>
    @endforeach
</div>

<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    @if ($doctors->isEmpty())
        <x-ui.empty-state icon="stethoscope" title="{{ \App\Models\Setting::get('doctors.empty_title', 'No doctors found') }}"
            description="{{ \App\Models\Setting::get('doctors.empty_description', 'Please check back soon or try a different department.') }}" />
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
                        @if ($doctor->department)
                            <p class="mt-1 text-xs font-medium text-content-muted">{{ $doctor->department->name }}</p>
                        @endif
                        @if ($doctor->experience_years)
                            <p class="doctor-card__experience">{{ $doctor->experience_years }}+ {{ \App\Models\Setting::get('doctors.experience_suffix', 'years experience') }}</p>
                        @endif
                        @if ($doctor->qualification)
                            <p class="doctor-card__qualification">{{ $doctor->qualification }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if ($doctors->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $doctors->links() }}
            </div>
        @endif
    @endif
</div>
</div>
