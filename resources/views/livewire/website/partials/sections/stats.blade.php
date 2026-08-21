<section class="stats" aria-label="Hospital statistics">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="stats__grid">
            @foreach ($section->content('items', []) as $item)
                <div>
                    <p class="stats__value">{{ $item['value'] }}</p>
                    <p class="stats__label">{{ $item['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
