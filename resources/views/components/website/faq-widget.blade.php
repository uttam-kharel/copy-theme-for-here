@php
    use \App\Models\Setting;
    $faqs = \App\Models\PageContent::where('section_key', 'faq')->orderBy('sort_order')->get();
@endphp

@if($faqs->count())
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">{{ Setting::get('faq_title', 'Frequently Asked Questions') }}</h2>
            <p class="mt-3 text-gray-600 dark:text-gray-400">{{ Setting::get('faq_subtitle', 'Find answers to common questions about our services') }}</p>
        </div>
        <div class="space-y-3" x-data="{ openFaq: null }">
            @foreach($faqs as $faq)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden" x-data="{ open: false }">
                <button x-on:click="open = !open; openFaq = {{ $faq->id }}" class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                    <span class="font-medium text-gray-900 dark:text-white pr-4">{{ $faq->content_value['question'] ?? $faq->title }}</span>
                    <x-ui.icon name="chevron-down" class="h-5 w-5 text-gray-400 shrink-0 transition-transform duration-200" x-bind:class="open && 'rotate-180'" />
                </button>
                <div x-show="open" x-collapse>
                    <div class="px-6 pb-5 text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        {!! $faq->content_value['answer'] ?? $faq->body !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
