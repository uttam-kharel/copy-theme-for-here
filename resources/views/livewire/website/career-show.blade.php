<div>
<section class="section">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <a href="{{ route('careers') }}"
            class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-content-muted hover:text-content-strong">
            <x-ui.icon name="chevron-left" class="h-4 w-4" />
            {{ \App\Models\Setting::get('careers.back_label', 'All Careers') }}
        </a>

        <div class="flex flex-wrap items-start gap-3">
            <h1 class="text-3xl sm:text-4xl">{{ $career->title }}</h1>
        </div>

        <div class="mt-3 flex flex-wrap gap-2">
            @if ($career->department)
                <span class="badge badge--primary">{{ $career->department }}</span>
            @endif
            <span class="badge badge--muted">{{ $career->type }}</span>
            @if ($career->location)
                <span class="badge badge--muted">{{ $career->location }}</span>
            @endif
            @if ($career->salary_range)
                <span class="badge badge--success">{{ $career->salary_range }}</span>
            @endif
        </div>

        <div class="mt-8 space-y-8">
            <div>
                <h2 class="text-lg font-semibold text-content-strong">{{ \App\Models\Setting::get('careers.description_heading', 'About This Role') }}</h2>
                <p class="mt-3 whitespace-pre-line text-content leading-relaxed">{{ $career->description }}</p>
            </div>

            @if ($career->requirements)
                <div>
                    <h2 class="text-lg font-semibold text-content-strong">{{ \App\Models\Setting::get('careers.requirements_heading', 'Requirements') }}</h2>
                    <p class="mt-3 whitespace-pre-line text-content leading-relaxed">{{ $career->requirements }}</p>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <h2 class="mb-6 text-2xl font-semibold text-content-strong">{{ \App\Models\Setting::get('careers.apply_heading', 'Apply For This Position') }}</h2>

        @if ($submitted)
            <x.ui.alert variant="success">
                {{ \App\Models\Setting::get('careers.apply_success', 'Thank you for your application! Our HR team will review it and get back to you soon.') }}
            </x.ui.alert>
        @else
            <form wire:submit="apply" class="card space-y-5 p-6 sm:p-8">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="field">
                        <label class="field__label" for="app-name">{{ \App\Models\Setting::get('careers.form_name_label', 'Full Name') }} *</label>
                        <input id="app-name" type="text" class="input" wire:model="name" autocomplete="name" />
                        @error('name') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="app-email">{{ \App\Models\Setting::get('careers.form_email_label', 'Email') }} *</label>
                        <input id="app-email" type="email" class="input" wire:model="email" autocomplete="email" />
                        @error('email') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="app-phone">{{ \App\Models\Setting::get('careers.form_phone_label', 'Phone') }}</label>
                        <input id="app-phone" type="tel" class="input" wire:model="phone" autocomplete="tel" />
                    </div>

                    <div class="field">
                        <label class="field__label" for="app-resume">{{ \App\Models\Setting::get('careers.form_resume_label', 'Resume (PDF/DOC, max 5MB)') }}</label>
                        <input id="app-resume" type="file" class="file-input" wire:model="resume"
                            accept=".pdf,.doc,.docx" />
                        @error('resume') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="field">                        <label class="field__label" for="app-cover">{{ \App\Models\Setting::get('careers.form_cover_label', 'Cover Letter') }}</label>
                    <textarea id="app-cover" rows="5" class="textarea" wire:model="cover_letter"
                        placeholder="{{ \App\Models\Setting::get('careers.form_cover_placeholder', 'Tell us why you are a great fit for this role...') }}"></textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--lg">
                    {{ \App\Models\Setting::get('careers.apply_button', 'Submit Application') }}
                    <x.ui.icon name="send" class="h-4.5 w-4.5" />
                </button>
            </form>
        @endif
    </div>
</section>
</div>
