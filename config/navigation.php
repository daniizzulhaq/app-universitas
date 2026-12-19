<?php

/*
|--------------------------------------------------------------------------
| Struktur menu publik
|--------------------------------------------------------------------------
| type "page"  => halaman statis dari tabel pages (section + slug)
| type "route" => halaman dinamis (route name)
| Halaman tambahan yang dibuat admin pada section yang sama otomatis
| ditambahkan ke grupnya.
*/

return [
    'profil' => [
        'label' => 'Profil',
        'icon' => 'building-library',
        'items' => [
            ['type' => 'page', 'slug' => 'tentang', 'label' => 'Tentang'],
            ['type' => 'page', 'slug' => 'sejarah', 'label' => 'Sejarah'],
            ['type' => 'page', 'slug' => 'visi-misi', 'label' => 'Visi & Misi'],
            ['type' => 'route', 'route' => 'leaders.index', 'label' => 'Pimpinan'],
            ['type' => 'page', 'slug' => 'struktur-organisasi', 'label' => 'Struktur Organisasi'],
            ['type' => 'page', 'slug' => 'legalitas-akreditasi', 'label' => 'Legalitas & Akreditasi'],
        ],
    ],
    'akademik' => [
        'label' => 'Akademik',
        'icon' => 'academic-cap',
        'items' => [
            ['type' => 'route', 'route' => 'programs.index', 'label' => 'Program Studi'],
            ['type' => 'page', 'slug' => 'kurikulum', 'label' => 'Kurikulum'],
            ['type' => 'route', 'route' => 'calendar.index', 'label' => 'Kalender Akademik'],
            ['type' => 'route', 'route' => 'lecturers.index', 'label' => 'Dosen'],
            ['type' => 'page', 'slug' => 'sistem-akademik', 'label' => 'Sistem Akademik'],
        ],
    ],
    'tri-dharma' => [
        'label' => 'Tri Dharma',
        'icon' => 'light-bulb',
        'items' => [
            ['type' => 'page', 'slug' => 'pendidikan', 'label' => 'Pendidikan'],
            ['type' => 'page', 'slug' => 'penelitian', 'label' => 'Penelitian'],
            ['type' => 'page', 'slug' => 'pengabdian', 'label' => 'Pengabdian'],
            ['type' => 'page', 'slug' => 'publikasi-jurnal', 'label' => 'Publikasi & Jurnal'],
        ],
    ],
    'kemahasiswaan' => [
        'label' => 'Kemahasiswaan',
        'icon' => 'user-group',
        'items' => [
            ['type' => 'page', 'slug' => 'organisasi', 'label' => 'Organisasi'],
            ['type' => 'page', 'slug' => 'kegiatan', 'label' => 'Kegiatan'],
            ['type' => 'route', 'route' => 'achievements.index', 'label' => 'Prestasi'],
            ['type' => 'page', 'slug' => 'beasiswa', 'label' => 'Beasiswa'],
            ['type' => 'page', 'slug' => 'alumni', 'label' => 'Alumni'],
        ],
    ],
    'informasi' => [
        'label' => 'Informasi',
        'icon' => 'newspaper',
        'items' => [
            ['type' => 'route', 'route' => 'posts.index', 'label' => 'Berita'],
            ['type' => 'route', 'route' => 'announcements.index', 'label' => 'Pengumuman'],
            ['type' => 'route', 'route' => 'agendas.index', 'label' => 'Agenda'],
            ['type' => 'route', 'route' => 'gallery.index', 'label' => 'Galeri'],
            ['type' => 'route', 'route' => 'downloads.index', 'label' => 'Download'],
        ],
    ],
];
