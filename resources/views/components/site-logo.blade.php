@props(['light' => false, 'compact' => false])
<a href="{{ route('home') }}" {{ $attributes->class(['site-logo', 'is-light' => $light]) }} aria-label="{{ $site->get('site_name') }} — Beranda">
    @if ($site->asset('logo'))<img src="{{ $site->asset('logo') }}" alt="Logo {{ $site->get('site_name') }}" class="site-logo-image">
    @else<span class="site-logo-mark">@svg('heroicon-o-building-library', 'size-7')</span>@endif
    @unless ($compact)<span class="site-logo-type"><strong>{{ $site->get('site_name') }}</strong><small>{{ $site->get('site_short_name') }} <span>·</span> {{ $site->get('founded_year') ? 'EST. '.$site->get('founded_year') : 'ILMU UNTUK MASA DEPAN' }}</small></span>@endunless
</a>
