<div>
<x.ui.section-heading
    eyebrow="{{ \App\Models\Setting::get('careers.eyebrow', 'Join our team') }}"
    title="{{ \App\Models\Setting::get('careers.title', 'Build Your Career With Us') }}"
    subtitle="{{ \App\Models\Setting::get('careers.subtitle', 'We are always looking for talented professionals who share our passion for patient care.') }}" />

<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    @if ($careers->isEmpty())
        <x-ui.empty-state icon="briefcase" title="{{ \App\Models\Setting::get('careers.empty_title', 'No open positions') }}"
            description="{{ \App\Models\Setting::get('careers.empty_description', 'We do not have any open positions right now. Check back soon or send your resume to our HR department.') }}" />
    @else
        <div class="space-y-4">
            @foreach ($careers as $job)
                <a href="{{ route('careers.show', $job) }}" class="card card--interactive block p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-content-strong">{{ $job->title }}</h2>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @if ($job->department)
                                    <span class="badge badge--primary">{{ $job->department }}</span>
                                @endif
                                <span class="badge badge--muted">{{ $job->type }}</span>
                                @if ($job->location)
                                    <span class="badge badge--muted">
                                        <x-ui.icon name="map-pin" class="h-3 w-3" />
                                        {{ $job->location }}
                                    </span>
                                @endif
                                @if ($job->salary_range)
                                    <span class="badge badge--success">{{ $job->salary_range }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 text-sm font-medium text-primary-700 dark:text-primary-300">
                            {{ \App\Models\Setting::get('careers.view_details', 'View Details') }}
                            <x-ui.icon name="arrow-right" class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-content-muted">{{ Str::limit($job->description, 150) }}</p>
                </a>
            @endforeach
        </div>
    @endif
</div>
</div>
