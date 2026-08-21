<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">{{ $title }}</h1>

        @if($video_url)
        <div class="relative aspect-video rounded-2xl overflow-hidden mb-8 bg-gray-900 shadow-lg">
            <iframe src="{{ $video_url }}" class="absolute inset-0 w-full h-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        @endif

        <div class="prose prose-lg dark:prose-invert max-w-none">{!! $content !!}</div>
        <div class="mt-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:underline font-medium">
                <x-ui.icon name="arrow-left" class="h-4 w-4" />
                Back to Home
            </a>
        </div>
    </div>
</div>
