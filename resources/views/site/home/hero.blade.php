@php($pmb = $site->pmb())
<section class="campus-hero" aria-labelledby="hero-heading">
    <div class="container-site hero-grid">
        <div class="hero-copy">
            <p class="hero-intro"><span class="status-dot"></span> SELAMAT DATANG DI {{ $site->get('site_name') }}</p>
            <h1 id="hero-heading">Langkah besar<br>untuk <span>masa depan.</span></h1>
            <p class="hero-description">{{ $site->get('site_tagline') }}. Temukan potensi terbaikmu, perluas wawasan, dan ciptakan perubahan bersama kami.</p>
            <div class="hero-actions">
                <a href="{{ route('pmb') }}" class="btn btn-primary btn-lg">Mulai Perjalananmu @svg('heroicon-m-arrow-up-right', 'size-5')</a>
                <a href="{{ route('programs.index') }}" class="hero-secondary">Jelajahi Program Studi @svg('heroicon-m-arrow-right', 'size-4')</a>
            </div>
            <div class="hero-proof">
                <span class="hero-proof-icon">@svg('heroicon-o-academic-cap', 'size-6')</span>
                <div><strong>Pendidikan bermakna. Dampak nyata.</strong><span>Belajar, bertumbuh, dan berkontribusi untuk Indonesia.</span></div>
            </div>
        </div>
        <div class="hero-visual">
            <img src="{{ $site->asset('hero_image') ?: asset('images/campus.webp') }}" alt="{{ $site->asset('hero_image') ? 'Kampus '.$site->get('site_name') : 'Ilustrasi suasana kampus dengan arsitektur tropis modern' }}" class="hero-photo" fetchpriority="high" width="1536" height="1024">
            <div class="hero-photo-shade"></div>
            @if ($site->get('accreditation'))
                <div class="hero-accreditation">@svg('heroicon-o-check-badge', 'size-7')<div><span>Akreditasi institusi</span><strong>{{ $site->get('accreditation') }}</strong></div></div>
            @else
                <div class="hero-accreditation">@svg('heroicon-o-globe-alt', 'size-7')<div><span>Wawasan global</span><strong>Berakar pada nilai lokal</strong></div></div>
            @endif
            <div class="hero-photo-caption"><span>YOUR NEXT CHAPTER STARTS HERE</span><p>Tempat ide bertemu<br>dengan kemungkinan.</p><a href="#tentang-kampus" aria-label="Kenali kampus lebih dekat">@svg('heroicon-m-arrow-down-right', 'size-6')</a></div>
            <a href="{{ route('pmb') }}" class="hero-admission"><span class="status-dot {{ $pmb['open'] ? 'is-open' : '' }}"></span><span><strong>{{ $pmb['label'] }}</strong><small>{{ $site->get('pmb_wave') ?: 'Informasi penerimaan mahasiswa baru' }}</small></span>@svg('heroicon-m-arrow-up-right', 'size-5')</a>
        </div>
    </div>
    <div class="container-site hero-bottom"><span>ILMU. KARAKTER. MASA DEPAN.</span><a href="#layanan-cepat">Temukan lebih banyak @svg('heroicon-m-arrow-down', 'size-4')</a></div>
</section>
