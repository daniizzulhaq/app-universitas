@php
    $pmb = $site->pmb();
    $registerUrl = $pmb['open'] && $site->get('pmb_url') ? $site->get('pmb_url') : null;
@endphp
<div class="admission-banner">
    <div class="admission-banner-grid">
        <div><p class="eyebrow">PENERIMAAN MAHASISWA BARU</p><h2>Masa depanmu<br>dimulai dari sini.</h2>@if ($site->get('pmb_wave'))<p class="mt-4 text-sm text-accent">{{ $site->get('pmb_wave') }}</p>@endif<p class="admission-banner-description">{{ $site->get('pmb_info') }}</p></div>
        <div class="admission-details">
            <span class="admission-status"><span class="status-dot"></span>{{ $pmb['label'] }}</span>
            <dl><div><dt>Pendaftaran dibuka</dt><dd>{{ $pmb['start']?->translatedFormat('d F Y') ?? 'Segera diumumkan' }}</dd></div><div><dt>Batas pendaftaran</dt><dd>{{ $pmb['end']?->translatedFormat('d F Y') ?? 'Segera diumumkan' }}</dd></div></dl>
            @if ($registerUrl)<a href="{{ $registerUrl }}" target="_blank" rel="noopener" class="btn btn-accent btn-lg">Daftar Sekarang @svg('heroicon-m-arrow-up-right', 'size-5')</a>
            @elseif (! request()->routeIs('pmb'))<a href="{{ route('pmb') }}" class="btn btn-accent btn-lg">{{ $pmb['open'] ? 'Daftar Sekarang' : 'Jelajahi Informasi PMB' }} @svg('heroicon-m-arrow-up-right', 'size-5')</a>
            @else<a href="{{ route('contact') }}" class="btn btn-accent btn-lg">Tanya Panitia PMB @svg('heroicon-m-arrow-up-right', 'size-5')</a>@endif
        </div>
    </div>
</div>
