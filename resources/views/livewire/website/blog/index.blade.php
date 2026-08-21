<div>
<x-ui.section-heading
    eyebrow="{{ \App\Models\Setting::get('blog.eyebrow', 'Health blog') }}"
    title="{{ \App\Models\Setting::get('blog.title', 'Tips For A Healthier Life') }}"
    subtitle="{{ \App\Models\Setting::get('blog.subtitle', 'Practical guidance from our doctors, written for you.') }}" />

<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
    @if ($posts->isEmpty())
        <x-ui.empty-state icon="newspaper" title="{{ \App\Models\Setting::get('blog.empty_title', 'No articles yet') }}"
            description="{{ \App\Models\Setting::get('blog.empty_description', 'Our doctors are writing. Check back soon.') }}" />
    @else
        <div class="blog-grid !mt-0">
            @foreach ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="card card--interactive post-card">
                    <div class="post-card__cover">
                        @if ($post->cover_image)
                            <img src="{{ Storage::url($post->cover_image) }}" alt="{{ $post->title }}" loading="lazy" />
                        @else
                            <x-ui.icon name="newspaper" class="h-10 w-10" />
                        @endif
                    </div>
                    <div class="post-card__body">
                        <span class="post-card__date">{{ $post->published_at?->format('M j, Y') }}</span>
                        <h2 class="post-card__title">{{ $post->title }}</h2>
                        <p class="post-card__excerpt">{{ Str::limit($post->excerpt, 110) }}</p>
                        <span class="inline-flex items-center gap-1 text-sm font-medium text-primary-700 dark:text-primary-300">
                            {{ \App\Models\Setting::get('blog.read_label', 'Read article') }}
                            <x-ui.icon name="arrow-right" class="h-4 w-4" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">{{ $posts->links() }}</div>
    @endif
</div>
</div>
