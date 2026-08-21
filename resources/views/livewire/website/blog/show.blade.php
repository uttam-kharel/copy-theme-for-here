<div>
<article class="article px-4 pb-20 pt-14 sm:px-6">
    <a href="{{ route('blog.index') }}"
        class="mb-6 inline-flex items-center gap-1.5 text-sm font-medium text-content-muted hover:text-content-strong">
        <x-ui.icon name="chevron-left" class="h-4 w-4" />
        {{ \App\Models\Setting::get('blog.back_label', 'Back to blog') }}
    </a>

    <span class="post-card__date block">
        {{ $post->published_at?->format('M j, Y') }}
        @if ($post->author)
            · {{ $post->author->name }}
        @endif
    </span>
    <h1 class="mt-2 text-3xl sm:text-4xl">{{ $post->title }}</h1>

    @if ($post->cover_image)
        <img src="{{ Storage::url($post->cover_image) }}" alt="{{ $post->title }}" class="article__cover" />
    @endif

    @if ($post->excerpt)
        <p class="text-lg text-content-muted">{{ $post->excerpt }}</p>
    @endif

    <div class="prose-content mt-6">
        {!! nl2br(e($post->body)) !!}
    </div>
</article>

@if ($related->isNotEmpty())
    <section class="section section--muted">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="mb-8 text-center text-2xl">{{ \App\Models\Setting::get('blog.related_title', 'Keep Reading') }}</h2>
            <div class="blog-grid !mt-0">
                @foreach ($related as $post)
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
                            <h3 class="post-card__title">{{ $post->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
</div>
