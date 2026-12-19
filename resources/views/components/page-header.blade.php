@props(['title', 'subtitle' => null, 'breadcrumbs' => [], 'image' => null])
<header class="page-masthead {{ $image ? 'has-image' : '' }}">
    @if ($image)<img src="{{ $image }}" alt="" class="page-masthead-image">@endif
    <div class="page-masthead-mark" aria-hidden="true">@svg('heroicon-o-building-library', 'size-full')</div>
    <div class="container-site page-masthead-inner">
        <nav aria-label="Breadcrumb"><ol class="breadcrumb-list"><li><a href="{{ route('home') }}">Beranda</a></li>
            @foreach ($breadcrumbs as $label => $url)<li>@svg('heroicon-m-chevron-right', 'size-3') @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>@endforeach
        </ol></nav>
        <p class="page-masthead-kicker">{{ $site->get('site_name') }}</p>
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p class="page-masthead-subtitle">{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</header>
