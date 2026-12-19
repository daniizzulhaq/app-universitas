@php
    $aboutText = $about?->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $about?->content)), 350) ?: $site->get('site_description');
@endphp
<section id="tentang-kampus" class="about-section section-space">
    <div class="container-site about-grid">
        <div class="about-visual">
            <img src="{{ $site->asset('about_image') ?: ($about?->imageUrl() ?: ($site->asset('hero_image') ?: asset('images/campus-life.webp'))) }}" alt="{{ $site->asset('about_image') || $about?->imageUrl() || $site->asset('hero_image') ? 'Tentang '.$site->get('site_name') : 'Ilustrasi lingkungan belajar kampus modern' }}" loading="lazy" width="1536" height="1024">
            <div class="about-note">@svg('heroicon-o-sparkles', 'size-7')<span>Ruang untuk tumbuh.<br><strong>Kesempatan untuk berdampak.</strong></span></div>
            <span class="about-corner" aria-hidden="true">+</span>
        </div>
        <div class="about-copy">
            <p class="eyebrow">MENGENAL KAMPUS</p>
            <h2>Lebih dari pendidikan.<br><span>Awal sebuah perubahan.</span></h2>
            <p class="about-description">{{ $aboutText }}</p>
            <div class="about-values">
                @foreach ([['Pendidikan yang relevan', 'Kembangkan ilmu dan keterampilan untuk masa depan.', 'academic-cap'], ['Komunitas yang mendukung', 'Tumbuh bersama dalam lingkungan yang menginspirasi.', 'user-group']] as [$title, $description, $icon])
                    <div>@svg('heroicon-o-'.$icon, 'size-6')<span><strong>{{ $title }}</strong><small>{{ $description }}</small></span></div>
                @endforeach
            </div>
            <a href="{{ route('page.show', ['profil', 'tentang']) }}" class="btn btn-outline">Kenali Kami Lebih Dekat @svg('heroicon-m-arrow-up-right', 'size-4')</a>
        </div>
    </div>
</section>
