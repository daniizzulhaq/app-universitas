<section class="campus-stats" aria-label="Data institusi">
    <div class="container-site stats-inner">
        <p class="stats-intro">Mengenal kampus<br><strong>melalui angka.</strong></p>
        <dl class="stats-grid">
            @foreach ([
                ['Program Studi', $programs->count()],
                ['Dosen', $lecturerCount],
                [$site->get('founded_year') ? 'Tahun Berdiri' : 'NPSN / Kode PT', $site->get('founded_year') ?: $site->get('npsn', '—')],
                ['Akreditasi Institusi', $site->get('accreditation', '—')],
            ] as [$label, $value])
                <div><dd>{{ $value }}</dd><dt>{{ $label }}</dt></div>
            @endforeach
        </dl>
    </div>
</section>
