<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Patient Feedback</h1>
                <div class="flex items-center gap-2 mt-2">
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="h-5 w-5 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @end
                    </div>
                    <span class="text-sm text-gray-500">{{ $avgRating }} average · {{ count($testimonials) }} reviews</span>
                </div>
            </div>
            <div class="flex gap-2">
                <button wire:click="$set('filterRating', 0)" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $filterRating === 0 ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 text-gray-600 border border-gray-200 dark:border-gray-700' }}">All</button>
                @for($i = 5; $i >= 3; $i--)
                <button wire:click="$set('filterRating', {{ $i }})" class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $filterRating === $i ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 text-gray-600 border border-gray-200 dark:border-gray-700' }}">{{ $i }}★+</button>
                @end
            </div>
        </div>

        @php
            $filteredFeedback = $filterRating === 0 ? $testimonials : array_filter($testimonials, fn($t) => $t['rating'] >= $filterRating);
        @endphp

        @if(count($filteredFeedback))
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($filteredFeedback as $feedback)
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-sm">
                            {{ strtoupper(substr($feedback['name'], 0, 2)) }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900 dark:text-white text-sm">{{ $feedback['name'] }}</div>
                            <div class="text-xs text-gray-400">{{ $feedback['created_at'] }}</div>
                        </div>
                    </div>
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="h-4 w-4 {{ $i <= $feedback['rating'] ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @end
                    </div>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $feedback['content'] }}</p>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
            <p class="text-gray-500">No feedback matches your filter</p>
        </div>
        @endif
    </div>
</div>
