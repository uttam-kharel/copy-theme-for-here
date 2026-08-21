<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Medical Glossary</h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">Understand medical terms used across our services</p>

        <div class="mb-8">
            <div class="relative">
                <x-ui.icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" />
                <input wire:model.live="search" type="text" placeholder="Search medical terms..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" />
            </div>
        </div>

        @php
            $filtered = collect($terms)->filter(fn($t) => empty($search) || str_contains(strtolower($t['term']), strtolower($search)) || str_contains(strtolower(strip_tags($t['definition'])), strtolower($search)));
            $grouped = $filtered->groupBy(fn($t) => strtoupper($t['term'][0]));
        @endphp

        @if($filtered->count())
            @foreach($grouped as $letter => $groupTerms)
            <div class="mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="h-10 w-10 rounded-xl bg-primary/10 text-primary font-bold text-lg flex items-center justify-center">{{ $letter }}</div>
                    <div class="h-px flex-1 bg-gray-200 dark:bg-gray-700"></div>
                </div>
                <div class="space-y-3 ml-[52px]">
                    @foreach($groupTerms as $term)
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700">
                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $term['term'] }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{!! $term['definition'] !!}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <x-ui.icon name="search" class="h-12 w-12 text-gray-300 mx-auto mb-3" />
                <p class="text-gray-500">{{ $search ? 'No terms found matching your search' : 'No glossary terms yet' }}</p>
            </div>
        @endif
    </div>
</div>
