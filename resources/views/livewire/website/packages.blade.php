<div>
<x.ui.section-heading
    eyebrow="{{ \App\Models\Setting::get('packages.eyebrow', 'Health Packages') }}"
    title="{{ \App\Models\Setting::get('packages.title', 'Preventive Health Check-ups') }}"
    subtitle="{{ \App\Models\Setting::get('packages.subtitle', 'Comprehensive health screening packages designed to detect potential issues early.') }}" />

<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    @if ($packages->isEmpty())
        <x-ui.empty-state icon="heart" title="{{ \App\Models\Setting::get('packages.empty_title', 'No packages available') }}"
            description="{{ \App\Models\Setting::get('packages.empty_description', 'Health packages are being prepared. Please check back soon.') }}" />
    @else
        <div class="packages-grid">
            @foreach ($packages as $pkg)
                <div class="card relative overflow-hidden p-6 {{ $pkg->is_popular ? 'ring-2 ring-primary-500' : '' }}">
                    @if ($pkg->is_popular)
                        <span class="absolute right-4 top-4 badge badge--success">
                            {{ \App\Models\Setting::get('packages.popular_badge', 'Most Popular') }}
                        </span>
                    @endif

                    @if ($pkg->icon)
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-950 dark:text-primary-400">
                            <x-ui.icon :name="$pkg->icon" class="h-6 w-6" />
                        </div>
                    @endif

                    <h3 class="text-lg font-semibold text-content-strong">{{ $pkg->name }}</h3>

                    @if ($pkg->description)
                        <p class="mt-2 text-sm text-content-muted">{{ $pkg->description }}</p>
                    @endif

                    <div class="mt-4">
                        <span class="text-3xl font-bold text-primary-700 dark:text-primary-300">₹{{ number_format($pkg->price) }}</span>
                        @if ($pkg->original_price)
                            <span class="ml-2 text-sm text-content-muted line-through">₹{{ number_format($pkg->original_price) }}</span>
                        @endif
                    </div>

                    @if ($pkg->features && count($pkg->features) > 0)
                        <ul class="mt-5 space-y-2">
                            @foreach ($pkg->features as $feature)
                                <li class="flex items-start gap-2 text-sm text-content">
                                    <x-ui.icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-primary-500" />
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ url(\App\Models\Setting::get('packages.cta_url', '/contact')) }}"
                        class="btn {{ $pkg->is_popular ? 'btn--primary' : 'btn--outline' }} mt-6 w-full text-center">
                        {{ \App\Models\Setting::get('packages.cta_label', 'Book Now') }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
</div>
