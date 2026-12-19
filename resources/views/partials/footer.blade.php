<footer class="site-footer">
    <div class="container-site">
        <div class="footer-invitation"><p>Temukan potensimu. <span>Wujudkan mimpimu.</span></p><a href="{{ route('pmb') }}">Bergabung bersama kami <span>@svg('heroicon-m-arrow-up-right', 'size-5')</span></a></div>
        <div class="footer-main">
            <div class="footer-brand"><x-site-logo light /><p>{{ $site->get('site_description') }}</p>@if ($site->get('npsn') || $site->get('accreditation'))<p class="footer-registration">@if ($site->get('npsn')) Kode PT: {{ $site->get('npsn') }} @endif @if ($site->get('accreditation')) · Akreditasi {{ $site->get('accreditation') }} @endif</p>@endif<div class="mt-5">@include('partials.social-links', ['dark' => true])</div></div>
            <div class="footer-nav">
                <div><h3>Jelajahi Kampus</h3><ul><li><a href="{{ route('page.show', ['profil', 'tentang']) }}">Tentang Kami</a></li><li><a href="{{ route('programs.index') }}">Program Studi</a></li><li><a href="{{ route('posts.index') }}">Berita Kampus</a></li><li><a href="{{ route('achievements.index') }}">Prestasi Mahasiswa</a></li><li><a href="{{ route('pmb') }}">Pendaftaran</a></li><li><a href="{{ route('gallery.index') }}">Galeri Kegiatan</a></li></ul></div>
                <div><h3>Layanan Akademik</h3><ul>
                    @foreach (['SIAKAD' => $site->get('siakad_url'), 'E-Learning' => $site->get('elearning_url'), 'Jurnal' => $site->get('journal_url'), 'Perpustakaan' => $site->get('library_url')] as $label => $url)
                        @if ($url)<li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a></li>@endif
                    @endforeach
                    <li><a href="{{ route('calendar.index') }}">Kalender Akademik</a></li><li><a href="{{ route('announcements.index') }}">Pengumuman</a></li><li><a href="{{ route('downloads.index') }}">Unduh Dokumen</a></li><li><a href="{{ route('contact') }}">Pusat Bantuan</a></li>
                </ul></div>
                <div><h3>Rujukan Resmi</h3><ul><li><a href="{{ $site->get('pddikti_url', 'https://pddikti.kemdiktisaintek.go.id') }}" target="_blank" rel="noopener">PDDikti ↗</a></li><li><a href="https://www.banpt.or.id" target="_blank" rel="noopener">BAN-PT ↗</a></li><li><a href="https://kemdiktisaintek.go.id" target="_blank" rel="noopener">Kemdiktisaintek ↗</a></li></ul></div>
            </div>
            <div class="footer-contact"><h3>Mari Terhubung</h3><ul>
                @if ($site->get('address'))<li>@svg('heroicon-o-map-pin', 'size-4')<span>{!! nl2br(e($site->get('address'))) !!}</span></li>@endif
                @if ($site->get('phone'))<li>@svg('heroicon-o-phone', 'size-4')<a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->get('phone')) }}">{{ $site->get('phone') }}</a></li>@endif
                @if ($site->get('email'))<li>@svg('heroicon-o-envelope', 'size-4')<a href="mailto:{{ $site->get('email') }}" class="break-all">{{ $site->get('email') }}</a></li>@endif
                @if ($site->get('service_hours'))<li>@svg('heroicon-o-clock', 'size-4')<span>{!! nl2br(e($site->get('service_hours'))) !!}</span></li>@endif
            </ul></div>
        </div>
    </div>
    <div class="footer-bottom"><div class="container-site footer-bottom-inner"><p>&copy; {{ now()->year }} {{ $site->get('site_name') }}. Seluruh hak cipta dilindungi.</p><div><a href="{{ route('sitemap') }}">Peta Situs</a><a href="{{ route('admin.login') }}" rel="nofollow">Portal Admin @svg('heroicon-m-arrow-up-right', 'inline size-3')</a></div></div></div>
</footer>
