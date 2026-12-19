@php($mapsUrl = $site->mapsEmbedUrl())
<div class="location-card">
    <div class="location-visual {{ $mapsUrl ? 'has-map' : '' }}">
        @if ($mapsUrl)
            <iframe src="{{ $mapsUrl }}" class="size-full min-h-[350px]" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi {{ $site->get('site_name') }}"></iframe>
        @else
            <img src="{{ $site->asset('hero_image') ?: asset('images/campus.webp') }}" alt="{{ $site->asset('hero_image') ? 'Kampus '.$site->get('site_name') : 'Ilustrasi lingkungan kampus' }}" loading="lazy" width="1536" height="1024">
            <div class="location-caption">@svg('heroicon-o-map-pin', 'size-7')<h3>Mari mengenal kampus<br>lebih dekat.</h3><p>Hubungi kami untuk informasi kunjungan dan lokasi kampus.</p></div>
        @endif
    </div>
    <div class="location-details"><h3>Kami siap menyambutmu.</h3>
        @foreach ([['map-pin', 'Alamat kampus', $site->get('address'), null], ['phone', 'Telepon', $site->get('phone'), $site->get('phone') ? 'tel:'.preg_replace('/[^0-9+]/', '', $site->get('phone')) : null], ['envelope', 'Email', $site->get('email'), $site->get('email') ? 'mailto:'.$site->get('email') : null], ['clock', 'Jam Layanan', $site->get('service_hours'), null]] as [$icon, $label, $value, $href])
            @if ($value)<div>@svg('heroicon-o-'.$icon, 'size-5')<dl><dt>{{ $label }}</dt><dd>@if ($href)<a href="{{ $href }}">{{ $value }}</a>@else{!! nl2br(e($value)) !!}@endif</dd></dl></div>@endif
        @endforeach
        @unless (request()->routeIs('contact'))<a href="{{ route('contact') }}" class="btn btn-primary">Hubungi Tim Kami @svg('heroicon-m-arrow-up-right', 'size-4')</a>@endunless
    </div>
</div>
