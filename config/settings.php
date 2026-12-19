<?php

/*
|--------------------------------------------------------------------------
| Definisi pengaturan identitas kampus
|--------------------------------------------------------------------------
| Satu sumber untuk: form admin (menu Pengaturan), aturan validasi, dan
| nilai fallback saat setting masih kosong. Tipe yang didukung:
| text, textarea, email, url, tel, color, image, date, toggle, select, maps.
*/

return [
    'groups' => [
        'identitas' => [
            'label' => 'Identitas',
            'icon' => 'building-library',
            'fields' => [
                'site_name' => ['label' => 'Nama kampus', 'type' => 'text', 'default' => 'Nama Universitas', 'rules' => 'required|string|max:150'],
                'site_short_name' => ['label' => 'Singkatan', 'type' => 'text', 'default' => 'UNIV', 'rules' => 'nullable|string|max:30'],
                'site_tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Unggul, Berkarakter, dan Berdaya Saing', 'rules' => 'nullable|string|max:200'],
                'site_description' => ['label' => 'Deskripsi singkat', 'type' => 'textarea', 'default' => 'Perguruan tinggi yang berkomitmen menyelenggarakan pendidikan, penelitian, dan pengabdian kepada masyarakat yang bermutu.', 'rules' => 'nullable|string|max:1000'],
                'npsn' => ['label' => 'NPSN / Kode PT', 'type' => 'text', 'default' => null, 'rules' => 'nullable|string|max:30'],
                'accreditation' => ['label' => 'Akreditasi institusi', 'type' => 'text', 'default' => null, 'rules' => 'nullable|string|max:60', 'help' => 'Mis. "Baik Sekali" atau "B".'],
                'accreditation_sk' => ['label' => 'No. SK akreditasi', 'type' => 'text', 'default' => null, 'rules' => 'nullable|string|max:120'],
                'founded_year' => ['label' => 'Tahun berdiri', 'type' => 'text', 'default' => null, 'rules' => 'nullable|digits:4'],
            ],
        ],
        'tampilan' => [
            'label' => 'Tampilan',
            'icon' => 'swatch',
            'fields' => [
                'logo' => ['label' => 'Logo', 'type' => 'image', 'default' => null, 'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048', 'help' => 'PNG/SVG transparan, tinggi minimal 128px.'],
                'favicon' => ['label' => 'Favicon', 'type' => 'image', 'default' => null, 'rules' => 'nullable|image|mimes:png,ico,svg|max:512'],
                'hero_image' => ['label' => 'Gambar hero beranda', 'type' => 'image', 'default' => null, 'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096', 'help' => 'Disarankan 1920×1080px.'],
                'about_image' => ['label' => 'Gambar bagian "Tentang"', 'type' => 'image', 'default' => null, 'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096'],
                'color_primary' => ['label' => 'Warna utama', 'type' => 'color', 'default' => '#123d32', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
                'color_accent' => ['label' => 'Warna aksen', 'type' => 'color', 'default' => '#d6ee9a', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
            ],
        ],
        'kontak' => [
            'label' => 'Kontak & Lokasi',
            'icon' => 'map-pin',
            'fields' => [
                'address' => ['label' => 'Alamat', 'type' => 'textarea', 'default' => null, 'rules' => 'nullable|string|max:500'],
                'email' => ['label' => 'Email', 'type' => 'email', 'default' => null, 'rules' => 'nullable|email|max:120'],
                'phone' => ['label' => 'Telepon', 'type' => 'tel', 'default' => null, 'rules' => 'nullable|string|max:40'],
                'whatsapp' => ['label' => 'WhatsApp', 'type' => 'tel', 'default' => null, 'rules' => 'nullable|string|max:40', 'help' => 'Format internasional, mis. 6281234567890.'],
                'service_hours' => ['label' => 'Jam layanan', 'type' => 'textarea', 'default' => "Senin – Jumat: 08.00 – 16.00 WIB\nSabtu: 08.00 – 12.00 WIB", 'rules' => 'nullable|string|max:300'],
                'maps_embed' => ['label' => 'Embed Google Maps', 'type' => 'maps', 'default' => null, 'rules' => 'nullable|string|max:2000', 'help' => 'Tempel kode <iframe> atau URL embed dari Google Maps (Bagikan → Sematkan peta).'],
            ],
        ],
        'sosmed' => [
            'label' => 'Media Sosial',
            'icon' => 'share',
            'fields' => [
                'instagram_url' => ['label' => 'Instagram', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'facebook_url' => ['label' => 'Facebook', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'youtube_url' => ['label' => 'YouTube', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'tiktok_url' => ['label' => 'TikTok', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
            ],
        ],
        'sistem' => [
            'label' => 'Sistem Informasi',
            'icon' => 'computer-desktop',
            'fields' => [
                'siakad_url' => ['label' => 'SIAKAD', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'elearning_url' => ['label' => 'E-Learning', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'journal_url' => ['label' => 'Jurnal', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'library_url' => ['label' => 'Perpustakaan', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255'],
                'pddikti_url' => ['label' => 'Profil PDDikti', 'type' => 'url', 'default' => 'https://pddikti.kemdiktisaintek.go.id', 'rules' => 'nullable|url|max:255'],
            ],
        ],
        'pmb' => [
            'label' => 'PMB',
            'icon' => 'user-plus',
            'fields' => [
                'pmb_open' => ['label' => 'Pendaftaran dibuka', 'type' => 'toggle', 'default' => '0', 'rules' => 'nullable|boolean'],
                'pmb_start_date' => ['label' => 'Tanggal buka', 'type' => 'date', 'default' => null, 'rules' => 'nullable|date'],
                'pmb_end_date' => ['label' => 'Tanggal tutup', 'type' => 'date', 'default' => null, 'rules' => 'nullable|date|after_or_equal:pmb_start_date'],
                'pmb_wave' => ['label' => 'Gelombang / periode', 'type' => 'text', 'default' => null, 'rules' => 'nullable|string|max:80', 'help' => 'Mis. "Gelombang I – TA 2027/2028".'],
                'pmb_url' => ['label' => 'Link formulir pendaftaran', 'type' => 'url', 'default' => null, 'rules' => 'nullable|url|max:255', 'help' => 'Kosongkan jika pendaftaran via WhatsApp/kontak.'],
                'pmb_info' => ['label' => 'Teks info PMB', 'type' => 'textarea', 'default' => 'Bergabunglah bersama kami dan wujudkan masa depan yang gemilang melalui pendidikan yang berkualitas.', 'rules' => 'nullable|string|max:2000'],
            ],
        ],
        'seo' => [
            'label' => 'SEO',
            'icon' => 'magnifying-glass',
            'fields' => [
                'meta_title' => ['label' => 'Meta title', 'type' => 'text', 'default' => null, 'rules' => 'nullable|string|max:70', 'help' => 'Kosongkan untuk memakai nama kampus.'],
                'meta_description' => ['label' => 'Meta description', 'type' => 'textarea', 'default' => null, 'rules' => 'nullable|string|max:170'],
            ],
        ],
    ],
];
