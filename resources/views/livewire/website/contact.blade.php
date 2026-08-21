<div>
<x.ui.section-heading
    eyebrow="{{ \App\Models\Setting::get('contact.page_eyebrow', 'Get in touch') }}"
    title="{{ \App\Models\Setting::get('contact.page_title', 'We are Here For You') }}"
    subtitle="{{ \App\Models\Setting::get('contact.page_subtitle', 'Send us a message and our team will get back to you within one working day.') }}" />

<div class="contact-page__grid mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    <div class="space-y-5">
        <div class="card flex items-start gap-4 p-5">
            <span class="contact-card__icon"><x.ui.icon name="phone" class="h-6 w-6" /></span>
            <div>
                <p class="text-sm font-semibold text-content-muted uppercase tracking-wide">{{ \App\Models\Setting::get('contact.card_phone_label', 'Phone') }}</p>
                <a href="tel:{{ \App\Models\Setting::get('contact.phone') }}" class="font-medium text-content-strong hover:text-primary-700">
                    {{ \App\Models\Setting::get('contact.phone') }}
                </a>
                <p class="mt-1 text-sm text-content-muted">{{ \App\Models\Setting::get('contact.card_emergency_prefix', 'Emergency:') }} {{ \App\Models\Setting::get('contact.emergency') }}</p>
            </div>
        </div>

        <div class="card flex items-start gap-4 p-5">
            <span class="contact-card__icon"><x.ui.icon name="mail" class="h-6 w-6" /></span>
            <div>
                <p class="text-sm font-semibold text-content-muted uppercase tracking-wide">{{ \App\Models\Setting::get('contact.card_email_label', 'Email') }}</p>
                <a href="mailto:{{ \App\Models\Setting::get('contact.email') }}" class="font-medium text-content-strong hover:text-primary-700">
                    {{ \App\Models\Setting::get('contact.email') }}
                </a>
            </div>
        </div>

        <div class="card flex items-start gap-4 p-5">
            <span class="contact-card__icon"><x.ui.icon name="map-pin" class="h-6 w-6" /></span>
            <div>
                <p class="text-sm font-semibold text-content-muted uppercase tracking-wide">{{ \App\Models\Setting::get('contact.card_address_label', 'Address') }}</p>
                <p class="font-medium text-content-strong">{{ \App\Models\Setting::get('contact.address') }}</p>
            </div>
        </div>

        <div class="card flex items-start gap-4 p-5">
            <span class="contact-card__icon"><x.ui.icon name="clock" class="h-6 w-6" /></span>
            <div>
                <p class="text-sm font-semibold text-content-muted uppercase tracking-wide">{{ \App\Models\Setting::get('contact.card_hours_label', 'OPD Hours') }}</p>
                <p class="font-medium text-content-strong">{{ \App\Models\Setting::get('contact.hours') }}</p>
            </div>
        </div>
    </div>

    <form wire:submit="submit" class="card space-y-5 p-6 sm:p-8" @class(['wire-loading' => false])>
        @if ($sent)
            <x.ui.alert variant="success">
                {{ \App\Models\Setting::get('contact.form_success', 'Thank you! Your message has been received. Our team will contact you shortly.') }}
            </x.ui.alert>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="field">
                <label class="field__label" for="name">{{ \App\Models\Setting::get('contact.form_name_label', 'Full Name') }} *</label>
                <input id="name" type="text" class="input" placeholder="{{ \App\Models\Setting::get('contact.form_name_placeholder', 'Your name') }}"
                    wire:model="name" autocomplete="name" />
                @error('name') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="email">{{ \App\Models\Setting::get('contact.form_email_label', 'Email') }} *</label>
                <input id="email" type="email" class="input" placeholder="{{ \App\Models\Setting::get('contact.form_email_placeholder', 'you@example.com') }}"
                    wire:model="email" autocomplete="email" spellcheck="false" />
                @error('email') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="phone">{{ \App\Models\Setting::get('contact.form_phone_label', 'Phone') }}</label>
                <input id="phone" type="tel" class="input" placeholder="{{ \App\Models\Setting::get('contact.form_phone_placeholder', '+91…') }}"
                    wire:model="phone" autocomplete="tel" inputmode="tel" />
                @error('phone') <p class="field__error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="subject">{{ \App\Models\Setting::get('contact.form_subject_label', 'Subject') }}</label>
                <input id="subject" type="text" class="input" placeholder="{{ \App\Models\Setting::get('contact.form_subject_placeholder', 'Appointment enquiry') }}"
                    wire:model="subject" />
                @error('subject') <p class="field__error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="field">
            <label class="field__label" for="message">{{ \App\Models\Setting::get('contact.form_message_label', 'Message') }} *</label>
            <textarea id="message" rows="5" class="textarea" placeholder="{{ \App\Models\Setting::get('contact.form_message_placeholder', 'How can we help?') }}"
                wire:model="message"></textarea>
            @error('message') <p class="field__error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn btn--primary btn--lg w-full sm:w-auto">
            {{ \App\Models\Setting::get('contact.form_button', 'Send Message') }}
            <x.ui.icon name="arrow-right" class="h-4.5 w-4.5" />
        </button>
    </form>
</div>
</div>
