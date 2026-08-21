@php
    use \App\Models\Setting;
@endphp

<div x-data="{
    open: false,
    email: '',
    subscribed: false,
    submitting: false,
    init() {
        window.addEventListener('open-newsletter', () => this.open = true);
    },
    async subscribe() {
        if (!this.email || this.submitting) return;
        this.submitting = true;
        try {
            await fetch('/api/newsletter/subscribe', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ email: this.email })
            });
            this.subscribed = true;
            this.email = '';
        } catch(e) {}
        this.submitting = false;
    }
}" class="fixed bottom-0 left-0 right-0 z-[190] bg-primary text-white p-4 shadow-lg" x-show="!localStorage.getItem('newsletter_dismissed')" x-transition x-cloak>
    <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center gap-4">
        <div class="flex-1 flex items-center gap-3">
            <x-ui.icon name="send" class="h-6 w-6 shrink-0" />
            <div>
                <p class="font-semibold">{{ Setting::get('newsletter_title', 'Subscribe to Health Updates') }}</p>
                <p class="text-sm text-white/80">{{ Setting::get('newsletter_subtitle', 'Get the latest health tips and hospital news') }}</p>
            </div>
        </div>
        <template x-if="!subscribed">
            <form x-on:submit.prevent="subscribe()" class="flex gap-2 w-full sm:w-auto">
                <input x-model="email" type="email" required placeholder="Enter your email"
                    class="px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/60 border border-white/30 focus:outline-none focus:border-white text-sm flex-1 sm:w-64" />
                <button type="submit" :disabled="submitting"
                    class="px-5 py-2 bg-white text-primary font-semibold rounded-lg hover:bg-white/90 transition-colors text-sm whitespace-nowrap disabled:opacity-50">
                    <span x-show="!submitting">{{ Setting::get('newsletter_button', 'Subscribe') }}</span>
                    <span x-show="submitting">...</span>
                </button>
            </form>
        </template>
        <template x-if="subscribed">
            <div class="flex items-center gap-2 text-white/90">
                <x-ui.icon name="shield-check" class="h-5 w-5" />
                <span class="font-medium">{{ Setting::get('newsletter_success', 'Thank you for subscribing!') }}</span>
            </div>
        </template>
        <button x-on:click="localStorage.setItem('newsletter_dismissed', 'true'); open = false" class="text-white/60 hover:text-white shrink-0">
            <x-ui.icon name="x" class="h-5 w-5" />
        </button>
    </div>
</div>
