@props(['eyebrow' => null, 'title', 'description' => null, 'link' => null, 'linkLabel' => 'Lihat semua', 'center' => false, 'light' => false])
<div {{ $attributes->class(['section-heading', 'is-centered' => $center, 'is-light' => $light]) }}>
    <div class="section-heading-copy">
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h2>{{ $title }}</h2>
        @if ($description)<p class="section-description">{{ $description }}</p>@endif
    </div>
    @if ($link && ! $center)<a href="{{ $link }}" class="section-heading-link">{{ $linkLabel }} <span>@svg('heroicon-m-arrow-up-right', 'size-5')</span></a>@endif
</div>
