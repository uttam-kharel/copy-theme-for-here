<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Download Center</h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">Brochures, forms, and informational documents</p>

        @php
            $categories = collect($files)->pluck('category')->unique()->values()->toArray();
        @endphp

        <div class="flex flex-wrap gap-2 mb-8">
            <button wire:click="$set('filter', 'all')" class="px-4 py-2 rounded-lg text-sm font-medium capitalize transition-colors {{ $filter === 'all' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700 hover:bg-gray-50' }}">All</button>
            @foreach($categories as $cat)
            <button wire:click="$set('filter', '{{ $cat }}')"
                class="px-4 py-2 rounded-lg text-sm font-medium capitalize transition-colors {{ $filter === $cat ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-700 hover:bg-gray-50' }}">
                {{ $cat }}
            </button>
            @endforeach
        </div>

        @php
            $filtered = $filter === 'all' ? $files : array_filter($files, fn($f) => strtolower($f['category']) === $filter);
        @endphp

        @if(count($filtered))
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($filtered as $file)
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 p-5 flex items-start gap-4 hover:shadow-md transition-shadow">
                    <div class="h-12 w-12 rounded-xl bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 flex items-center justify-center font-bold text-sm shrink-0">
                        {{ strtoupper($file['file_type']) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 dark:text-white text-sm">{{ $file['title'] }}</h3>
                        @if($file['description'])
                        <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ strip_tags($file['description']) }}</p>
                        @endif
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-xs text-gray-400">{{ $file['category'] }}</span>
                            @if($file['file_size'])
                            <span class="text-xs text-gray-400">· {{ $file['file_size'] }}</span>
                            @endif
                        </div>
                    </div>
                    @if($file['url'])
                    <a href="{{ $file['url'] }}" target="_blank" rel="noopener"
                        class="shrink-0 h-9 w-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors">
                        <x-ui.icon name="download" class="h-4 w-4" />
                    </a>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                <x-ui.icon name="download" class="h-12 w-12 text-gray-300 mx-auto mb-3" />
                <p class="text-gray-500">No downloads available{{ $filter !== 'all' ? ' in this category' : '' }}</p>
            </div>
        @endif
    </div>
</div>
