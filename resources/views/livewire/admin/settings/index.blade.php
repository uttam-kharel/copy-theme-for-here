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
