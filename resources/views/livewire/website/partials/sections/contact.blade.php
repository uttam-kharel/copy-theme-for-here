<section class="section section--muted">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        <div class="contact-grid">
            <a href="tel:{{ \App\Models\Setting::get('contact.phone') }}" class="card card--interactive contact-card">
                <span class="contact-card__icon"><x-ui.icon name="phone" class="h-6 w-6" /></span>
                <span class="contact-card__label">Call Us</span>
                <span class="contact-card__value">{{ \App\Models\Setting::get('contact.phone') }}</span>
            </a>

            <a href="mailto:{{ \App\Models\Setting::get('contact.email') }}" class="card card--interactive contact-card">
                <span class="contact-card__icon"><x-ui.icon name="mail" class="h-6 w-6" /></span>
                <span class="contact-card__label">Email</span>
                <span class="contact-card__value">{{ \App\Models\Setting::get('contact.email') }}</span>
            </a>

            <div class="card contact-card">
                <span class="contact-card__icon"><x-ui.icon name="map-pin" class="h-6 w-6" /></span>
                <span class="contact-card__label">Visit Us</span>
                <span class="contact-card__value">{{ \App\Models\Setting::get('contact.address') }}</span>
            </div>

            <div class="card contact-card">
                <span class="contact-card__icon"><x-ui.icon name="clock" class="h-6 w-6" /></span>
                <span class="contact-card__label">OPD Hours</span>
                <span class="contact-card__value">{{ \App\Models\Setting::get('contact.hours') }}</span>
            </div>
        </div>
    </div>
</section>
