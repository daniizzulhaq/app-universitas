<div class="site-topbar">
    <div class="container-site site-topbar-inner">
        <p class="topbar-welcome">@svg('heroicon-o-globe-alt', 'size-3') Website Resmi {{ $site->get('site_short_name') }}</p>
        <nav class="topbar-links" aria-label="Pintasan informasi">
            <a href="{{ route('announcements.index') }}">Pengumuman</a>
            <a href="{{ route('downloads.index') }}" class="topbar-secondary">Unduh Dokumen</a>
            <a href="{{ route('contact') }}" class="topbar-secondary">Hubungi Kami @svg('heroicon-m-arrow-up-right', 'size-3')</a>
            @if ($site->get('siakad_url'))<a href="{{ $site->get('siakad_url') }}" target="_blank" rel="noopener">Portal Mahasiswa @svg('heroicon-m-arrow-up-right', 'size-3')</a>@endif
        </nav>
    </div>
</div>
