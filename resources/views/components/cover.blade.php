@props(['src' => null, 'alt' => '', 'icon' => 'photo'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('object-cover') }}>
@else
    <div {{ $attributes->class('grid place-items-center bg-gradient-to-br from-primary-100 via-primary-50 to-accent-50 text-primary-300') }} role="img" aria-label="{{ $alt }}">
        @svg('heroicon-o-'.$icon, 'size-10')
    </div>
@endif
