<div class="mx-auto max-w-4xl">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-header__title">Hospital Settings</h1>
            <p class="admin-page-header__subtitle">Global details used across the website.</p>
        </div>
    </div>

    @if (session('status'))
        <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
    @endif

    <form wire:submit="save" class="space-y-6">
        <section class="card p-6">
            <h2 class="mb-4 font-semibold text-content-strong">General</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="field__label" for="site-name">Hospital Name *</label>
                    <input id="site-name" type="text" class="input" wire:model.blur="settings.site.name" />
                    @error('settings.site.name') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="field__label" for="site-tagline">Tagline</label>
                    <input id="site-tagline" type="text" class="input" wire:model="settings.site.tagline" />
                    @error('settings.site.tagline') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field sm:col-span-2">
                    <label class="field__label" for="site-description">Short Description</label>
                    <textarea id="site-description" rows="2" class="textarea !min-h-0"
                        wire:model="settings.site.description"></textarea>
                    @error('settings.site.description') <p class="field__error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 grid gap-5 border-t border-line pt-6 sm:grid-cols-2">
                <livewire:cms.media-picker setting-key="images.hero" label="Hero Image" :key="'picker-hero'" />
                <livewire:cms.media-picker setting-key="images.about" label="About Image" :key="'picker-about'" />
            </div>

            <div class="mt-6 border-t border-line pt-6">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="field">
                        <label class="field__label" for="header-cta">Header CTA Button Text</label>
                        <input id="header-cta" type="text" class="input" wire:model="settings.header.cta_label"
                            placeholder="Book Appointment" />
                        @error('settings.header.cta_label') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="mb-4 font-semibold text-content-strong">Contact Information</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="field">
                    <label class="field__label" for="contact-phone">Phone *</label>
                    <input id="contact-phone" type="text" class="input" wire:model.blur="settings.contact.phone" />
                    @error('settings.contact.phone') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="field__label" for="contact-emergency">Emergency Number</label>
                    <input id="contact-emergency" type="text" class="input" wire:model="settings.contact.emergency" />
                    @error('settings.contact.emergency') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="field__label" for="contact-email">Email *</label>
                    <input id="contact-email" type="email" class="input" wire:model.blur="settings.contact.email" />
                    @error('settings.contact.email') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="field__label" for="contact-hours">OPD Hours</label>
                    <input id="contact-hours" type="text" class="input" wire:model="settings.contact.hours" />
                    @error('settings.contact.hours') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field sm:col-span-2">
                    <label class="field__label" for="contact-address">Address *</label>
                    <textarea id="contact-address" rows="2" class="textarea !min-h-0"
                        wire:model="settings.contact.address"></textarea>
                    @error('settings.contact.address') <p class="field__error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 border-t border-line pt-6">
                <h3 class="mb-4 text-sm font-semibold text-content-muted uppercase tracking-wide">Contact Page</h3>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="field">
                        <label class="field__label" for="contact-eyebrow">Page Eyebrow</label>
                        <input id="contact-eyebrow" type="text" class="input" wire:model="settings.contact.page_eyebrow"
                            placeholder="Get in touch" />
                        @error('settings.contact.page_eyebrow') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label class="field__label" for="contact-title">Page Title</label>
                        <input id="contact-title" type="text" class="input" wire:model="settings.contact.page_title"
                            placeholder="We are Here For You" />
                        @error('settings.contact.page_title') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field sm:col-span-2">
                        <label class="field__label" for="contact-subtitle">Page Subtitle</label>
                        <textarea id="contact-subtitle" rows="2" class="textarea !min-h-0"
                            wire:model="settings.contact.page_subtitle"></textarea>
                        @error('settings.contact.page_subtitle') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label class="field__label" for="contact-btn">Form Button Text</label>
                        <input id="contact-btn" type="text" class="input" wire:model="settings.contact.form_button"
                            placeholder="Send Message" />
                        @error('settings.contact.form_button') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field sm:col-span-2">
                        <label class="field__label" for="contact-success">Form Success Message</label>
                        <textarea id="contact-success" rows="2" class="textarea !min-h-0"
                            wire:model="settings.contact.form_success"></textarea>
                        @error('settings.contact.form_success') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4 border-t border-line pt-4">
                    <h4 class="mb-3 text-xs font-semibold text-content-muted uppercase tracking-wide">Contact Card Labels</h4>
                    <div class="grid gap-4 sm:grid-cols-4">
                        <div class="field">
                            <label class="field__label" for="card-phone">Phone Label</label>
                            <input id="card-phone" type="text" class="input" wire:model="settings.contact.card_phone_label" placeholder="Phone" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="card-email">Email Label</label>
                            <input id="card-email" type="text" class="input" wire:model="settings.contact.card_email_label" placeholder="Email" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="card-address">Address Label</label>
                            <input id="card-address" type="text" class="input" wire:model="settings.contact.card_address_label" placeholder="Address" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="card-hours">Hours Label</label>
                            <input id="card-hours" type="text" class="input" wire:model="settings.contact.card_hours_label" placeholder="OPD Hours" />
                        </div>
                    </div>
                    <div class="field mt-3">
                        <label class="field__label" for="card-emergency-prefix">Emergency Prefix</label>
                        <input id="card-emergency-prefix" type="text" class="input sm:max-w-xs" wire:model="settings.contact.card_emergency_prefix" placeholder="Emergency:" />
                    </div>
                </div>

                <div class="mt-4 border-t border-line pt-4">
                    <h4 class="mb-3 text-xs font-semibold text-content-muted uppercase tracking-wide">Form Field Labels</h4>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="field">
                            <label class="field__label" for="form-name-label">Name Label</label>
                            <input id="form-name-label" type="text" class="input" wire:model="settings.contact.form_name_label" placeholder="Full Name" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-email-label">Email Label</label>
                            <input id="form-email-label" type="text" class="input" wire:model="settings.contact.form_email_label" placeholder="Email" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-phone-label">Phone Label</label>
                            <input id="form-phone-label" type="text" class="input" wire:model="settings.contact.form_phone_label" placeholder="Phone" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-subject-label">Subject Label</label>
                            <input id="form-subject-label" type="text" class="input" wire:model="settings.contact.form_subject_label" placeholder="Subject" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-message-label">Message Label</label>
                            <input id="form-message-label" type="text" class="input" wire:model="settings.contact.form_message_label" placeholder="Message" />
                        </div>
                    </div>
                    <div class="grid gap-4 mt-3 sm:grid-cols-3">
                        <div class="field">
                            <label class="field__label" for="form-name-ph">Name Placeholder</label>
                            <input id="form-name-ph" type="text" class="input" wire:model="settings.contact.form_name_placeholder" placeholder="Your name" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-email-ph">Email Placeholder</label>
                            <input id="form-email-ph" type="text" class="input" wire:model="settings.contact.form_email_placeholder" placeholder="you@example.com" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-phone-ph">Phone Placeholder</label>
                            <input id="form-phone-ph" type="text" class="input" wire:model="settings.contact.form_phone_placeholder" placeholder="+91…" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-subject-ph">Subject Placeholder</label>
                            <input id="form-subject-ph" type="text" class="input" wire:model="settings.contact.form_subject_placeholder" placeholder="Appointment enquiry" />
                        </div>
                        <div class="field">
                            <label class="field__label" for="form-message-ph">Message Placeholder</label>
                            <input id="form-message-ph" type="text" class="input" wire:model="settings.contact.form_message_placeholder" placeholder="How can we help?" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="mb-4 font-semibold text-content-strong">Social Links</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'twitter' => 'X (Twitter)', 'youtube' => 'YouTube'] as $network => $label)
                    <div class="field">
                        <label class="field__label" for="social-{{ $network }}">{{ $label }}</label>
                        <input id="social-{{ $network }}" type="url" class="input"
                            placeholder="https://…" wire:model="settings.social.{{ $network }}" />
                        @error("settings.social.{$network}") <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card p-6">
            <h2 class="mb-4 font-semibold text-content-strong">Footer</h2>
            <div class="grid gap-5">
                <div class="field">
                    <label class="field__label" for="footer-about">About Text</label>
                    <textarea id="footer-about" rows="3" class="textarea !min-h-0"
                        wire:model="settings.footer.about"></textarea>
                    @error('settings.footer.about') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label class="field__label" for="footer-copyright">Copyright Line</label>
                    <input id="footer-copyright" type="text" class="input" wire:model="settings.footer.copyright" />
                    <p class="field__hint">Use <code>:year</code> to insert the current year automatically.</p>
                    @error('settings.footer.copyright') <p class="field__error">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-5 border-t border-line pt-5 sm:grid-cols-3">
                    <div class="field">
                        <label class="field__label" for="footer-quick-links">Quick Links Heading</label>
                        <input id="footer-quick-links" type="text" class="input" wire:model="settings.footer.quick_links_heading"
                            placeholder="Quick Links" />
                    </div>
                    <div class="field">
                        <label class="field__label" for="footer-patients">Patients Heading</label>
                        <input id="footer-patients" type="text" class="input" wire:model="settings.footer.patients_heading"
                            placeholder="For Patients" />
                    </div>
                    <div class="field">
                        <label class="field__label" for="footer-contact">Contact Heading</label>
                        <input id="footer-contact" type="text" class="input" wire:model="settings.footer.contact_heading"
                            placeholder="Contact" />
                    </div>
                </div>
                <div class="field sm:grid-cols-2">
                    <label class="field__label" for="footer-emergency">Emergency Prefix</label>
                    <input id="footer-emergency" type="text" class="input" wire:model="settings.footer.emergency_prefix"
                        placeholder="Emergency:" />
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="btn btn--primary btn--lg">
                <x-ui.icon name="save" class="h-4.5 w-4.5" />
                Save All Settings
            </button>
        </div>
    </form>
</div>
