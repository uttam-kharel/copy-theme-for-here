@php
    $button = $section->content('button', ['label' => 'Book an Appointment', 'url' => '/contact']);
@endphp

<section class="section !pt-0">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="cta-strip">
            <h2 class="cta-strip__title">{{ $section->heading }}</h2>
            <p class="cta-strip__text">{{ $section->body }}</p>
            <a href="{{ url($button['url']) }}" class="btn btn--inverse btn--lg mt-8">
                {{ $button['label'] }}
                <x-ui.icon name="arrow-right" class="h-4.5 w-4.5" />
            </a>
        </div>
    </div>
</section>
