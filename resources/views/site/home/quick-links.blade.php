@php
    $systemPage = route('page.show', ['akademik', 'sistem-akademik']);
    $quickLinks = [
        ['SIAKAD', 'Portal akademik', 'computer-desktop', $site->get('siakad_url', $systemPage), (bool) $site->get('siakad_url')],
        ['E-Learning', 'Belajar tanpa batas', 'book-open', $site->get('elearning_url', $systemPage), (bool) $site->get('elearning_url')],
        ['Kalender Akademik', 'Rencanakan studimu', 'calendar-days', route('calendar.index'), false],
        ['Perpustakaan', 'Jelajahi pengetahuan', 'building-library', $site->get('library_url', $systemPage), (bool) $site->get('library_url')],
    ];
@endphp
<section class="quick-services" aria-labelledby="layanan-cepat">
    <div class="container-site quick-services-inner">
        <div class="quick-services-label"><span>AKSES CEPAT</span><h2 id="layanan-cepat">Selalu terhubung.</h2></div>
        <div class="quick-services-grid">
            @foreach ($quickLinks as [$label, $description, $icon, $url, $external])
                <a href="{{ $url }}" @if ($external) target="_blank" rel="noopener" @endif class="service-link">
                    <span class="service-icon">@svg('heroicon-o-'.$icon, 'size-6')</span><span><strong>{{ $label }}</strong><small>{{ $description }}</small></span>@svg('heroicon-m-arrow-up-right', 'service-arrow size-4')
                </a>
            @endforeach
        </div>
    </div>
</section>
