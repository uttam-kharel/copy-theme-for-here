<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="section-head">
            <span class="section-head__eyebrow">{{ $section->subheading }}</span>
            <h2 class="section-head__title">{{ $section->heading }}</h2>
            <p class="section-head__subtitle">{{ $section->body }}</p>
        </div>

        <div class="testimonials-grid">
            @foreach ($testimonials as $testimonial)
                <figure class="card testimonial-card m-0">
                    <x-ui.icon name="quote" class="testimonial-card__quote-mark h-8 w-8" />
                    <blockquote class="testimonial-card__text">{{ $testimonial->quote }}</blockquote>

                    <span class="testimonial-card__stars" aria-label="{{ $testimonial->rating }} out of 5 stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <x-ui.icon name="star" class="h-4 w-4"
                                @class(['opacity-25' => $i > $testimonial->rating]) />
                        @endfor
                    </span>

                    <figcaption class="testimonial-card__author">
                        <span class="testimonial-card__avatar">
                            {{ collect(explode(' ', $testimonial->patient_name))->map(fn ($word) => mb_substr($word, 0, 1))->implode('') }}
                        </span>
                        <span>
                            <span class="block testimonial-card__name">{{ $testimonial->patient_name }}</span>
                            <span class="block testimonial-card__location">{{ $testimonial->location }}</span>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
