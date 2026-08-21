@props(['eyebrow' => null, 'title', 'subtitle' => null])

<div class="section-head">
    @if ($eyebrow)
        <span class="section-head__eyebrow">{{ $eyebrow }}</span>
    @endif
    <h1 class="section-head__title">{{ $title }}</h1>
    @if ($subtitle)
        <p class="section-head__subtitle">{{ $subtitle }}</p>
    @endif
</div>
