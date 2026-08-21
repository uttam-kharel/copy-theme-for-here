<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">{{ $title }}</h1>
        <div class="prose prose-lg dark:prose-invert max-w-none">{!! $content !!}</div>
        <div class="mt-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-primary hover:underline font-medium">
                <x-ui.icon name="arrow-left" class="h-4 w-4" />
                Back to Home
            </a>
        </div>
    </div>
</div>
