<section class="section section--muted">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        @php
            $cards = $section->content('cards', [
                ['icon' => 'phone', 'label' => 'Call Us', 'value' => \App\Models\Setting::get('contact.phone'), 'link' => 'tel:' . \App\Models\Setting::get('contact.phone')],
                ['icon' => 'mail', 'label' => 'Email', 'value' => \App\Models\Setting::get('contact.email'), 'link' => 'mailto:' . \App\Models\Setting::get('contact.email')],
                ['icon' => 'map-pin', 'label' => 'Visit Us', 'value' => \App\Models\Setting::get('contact.address')],
                ['icon' => 'clock', 'label' => 'OPD Hours', 'value' => \App\Models\Setting::get('contact.hours')],
            ]);
        @endphp

        <div class="contact-grid">
            @foreach ($cards as $card)
                @if ($card['link'] ?? null)
                    <a href="{{ $card['link'] }}" class="card card--interactive contact-card">
                        <span class="contact-card__icon"><x-ui.icon :name="$card['icon']" class="h-6 w-6" /></span>
                        <span class="contact-card__label">{{ $card['label'] }}</span>
                        <span class="contact-card__value">{{ $card['value'] }}</span>
                    </a>
                @else
                    <div class="card contact-card">
                        <span class="contact-card__icon"><x-ui.icon :name="$card['icon']" class="h-6 w-6" /></span>
                        <span class="contact-card__label">{{ $card['label'] }}</span>
                        <span class="contact-card__value">{{ $card['value'] }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
