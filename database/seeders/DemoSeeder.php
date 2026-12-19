<?php

namespace Database\Seeders;

use App\Models\AcademicCalendar;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Download;
use App\Models\Leader;
use App\Models\Lecturer;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Konten contoh yang netral (fiktif) untuk melihat tampilan situs.
 * Jalankan: php artisan db:seed --class=DemoSeeder
 * Identitas kampus TIDAK diisi — atur sendiri lewat menu Pengaturan.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        $programs = collect([
            ['S1', 'Manajemen', 'Baik Sekali', 'Membekali mahasiswa dengan kemampuan pengelolaan organisasi, pemasaran, keuangan, dan sumber daya manusia.'],
            ['S1', 'Akuntansi', 'Baik Sekali', 'Menyiapkan akuntan profesional yang menguasai pelaporan keuangan, audit, dan perpajakan.'],
            ['S1', 'Informatika', 'Baik', 'Fokus pada rekayasa perangkat lunak, kecerdasan buatan, dan keamanan sistem.'],
            ['S1', 'Hukum', 'Baik', 'Mencetak sarjana hukum yang berintegritas dan memahami dinamika hukum nasional.'],
            ['D3', 'Administrasi Perkantoran', 'Baik', 'Program vokasi untuk tenaga administrasi yang terampil dan siap kerja.'],
            ['S2', 'Magister Manajemen', 'Baik', 'Pendidikan lanjut bagi profesional dan pimpinan organisasi.'],
        ])->map(fn ($p, $i) => StudyProgram::query()->firstOrCreate(['name' => $p[1]], [
            'degree' => $p[0], 'accreditation' => $p[2], 'excerpt' => $p[3], 'sort_order' => $i + 1, 'is_active' => true,
            'description' => '<div>'.$p[3].' Kurikulum disusun berbasis capaian pembelajaran dan kebutuhan dunia kerja.</div>',
        ]));

        $names = ['Andi Pratama', 'Siti Rahmawati', 'Budi Santoso', 'Dewi Lestari', 'Rizki Hidayat', 'Nur Aisyah', 'Fajar Nugroho', 'Maya Sari', 'Hendra Wijaya', 'Rina Marlina', 'Yusuf Maulana', 'Lina Kartika'];
        foreach ($names as $i => $name) {
            Lecturer::query()->firstOrCreate(['name' => $name.', M.Si.'], [
                'study_program_id' => $programs[$i % $programs->count()]->id,
                'nidn' => sprintf('01%08d', $i + 1),
                'functional_position' => Lecturer::POSITIONS[$i % 4 + 1],
                'education' => 'S2',
                'expertise' => ['Manajemen Strategik', 'Akuntansi Keuangan', 'Rekayasa Perangkat Lunak', 'Hukum Perdata'][$i % 4],
            ]);
        }

        foreach ([['Rektor', 'Prof. Dr. Ahmad Fauzi, M.M.'], ['Wakil Rektor I', 'Dr. Sri Wahyuni, M.Pd.'], ['Wakil Rektor II', 'Dr. Agus Setiawan, M.Ak.'], ['Wakil Rektor III', 'Dr. Ratna Dewi, M.H.']] as $i => [$position, $name]) {
            Leader::query()->firstOrCreate(['position' => $position], ['name' => $name, 'period' => '2024–2028', 'sort_order' => $i + 1]);
        }

        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $categories = Category::all();
        $titles = [
            'Kampus Gelar Wisuda Sarjana dan Diploma Tahun Ini',
            'Mahasiswa Informatika Kembangkan Aplikasi Layanan Desa',
            'Penandatanganan Kerja Sama dengan Dunia Industri',
            'Dosen Raih Hibah Penelitian Tingkat Nasional',
            'Kuliah Umum: Transformasi Digital untuk UMKM',
            'Pelatihan Penulisan Artikel Ilmiah bagi Dosen Muda',
            'Pengabdian Masyarakat: Literasi Keuangan untuk Warga',
            'Penyambutan Mahasiswa Baru Berlangsung Meriah',
        ];
        foreach ($titles as $i => $title) {
            Post::query()->firstOrCreate(['title' => $title], [
                'category_id' => $categories[$i % $categories->count()]->id,
                'user_id' => $admin?->id,
                'image' => $this->makeImage("demo/post-{$i}.jpg", $i),
                'content' => '<div>Ini adalah contoh isi berita. Ganti atau hapus melalui panel admin pada menu <strong>Berita</strong>.</div><div><br></div><div>Kegiatan ini diikuti oleh civitas akademika dan menjadi bagian dari komitmen kampus dalam menjalankan Tri Dharma Perguruan Tinggi.</div>',
                'published_at' => now()->subDays($i * 3),
                'is_published' => true,
            ]);
        }

        foreach (['Jadwal Ujian Akhir Semester Ganjil', 'Pengisian KRS Semester Genap', 'Pendaftaran Beasiswa Prestasi Dibuka'] as $i => $title) {
            Announcement::query()->firstOrCreate(['title' => $title], [
                'content' => '<div>Contoh pengumuman. Informasi lengkap dapat diperbarui melalui panel admin.</div>',
                'is_important' => $i === 0,
                'published_at' => now()->subDays($i),
                'expires_at' => now()->addMonth(),
            ]);
        }

        foreach (['Seminar Nasional Ekonomi Digital', 'Lomba Karya Tulis Ilmiah Mahasiswa', 'Rapat Kerja Tahunan'] as $i => $title) {
            Agenda::query()->firstOrCreate(['title' => $title], [
                'start_at' => now()->addDays(($i + 1) * 6)->setTime(9, 0),
                'end_at' => now()->addDays(($i + 1) * 6)->setTime(15, 0),
                'location' => 'Aula Utama Kampus',
                'description' => '<div>Contoh deskripsi agenda kegiatan.</div>',
            ]);
        }

        foreach ([['Juara 1 Lomba Business Plan', 'Nasional'], ['Medali Perak Kompetisi Pemrograman', 'Internasional'], ['Juara 2 Debat Hukum', 'Provinsi']] as $i => [$title, $level]) {
            Achievement::query()->firstOrCreate(['title' => $title], [
                'student_name' => $names[$i + 3],
                'study_program_id' => $programs[$i]->id,
                'level' => $level,
                'rank' => explode(' ', $title)[0].' '.explode(' ', $title)[1],
                'achieved_at' => now()->subMonths($i + 1),
                'image' => $this->makeImage("demo/achievement-{$i}.jpg", $i + 10),
            ]);
        }

        $year = now()->month >= 8 ? now()->year.'/'.(now()->year + 1) : (now()->year - 1).'/'.now()->year;
        $start = now()->month >= 8 ? now()->setDate(now()->year, 9, 1) : now()->setDate(now()->year - 1, 9, 1);
        foreach ([['Ganjil', 'Perkuliahan Semester Ganjil', 0, 110], ['Ganjil', 'Ujian Tengah Semester', 49, 56], ['Ganjil', 'Ujian Akhir Semester', 112, 126], ['Genap', 'Perkuliahan Semester Genap', 155, 265], ['Genap', 'Ujian Akhir Semester Genap', 266, 280]] as [$semester, $title, $from, $to]) {
            AcademicCalendar::query()->firstOrCreate(['academic_year' => $year, 'title' => $title], [
                'semester' => $semester, 'start_date' => $start->copy()->addDays($from), 'end_date' => $start->copy()->addDays($to),
            ]);
        }

        $album = Album::query()->firstOrCreate(['title' => 'Dokumentasi Kegiatan Kampus'], ['event_date' => now()->subWeek(), 'is_published' => true]);
        if ($album->photos()->doesntExist()) {
            foreach (range(0, 7) as $i) {
                $album->photos()->create(['image' => $this->makeImage("gallery/demo-{$i}.jpg", $i + 20), 'caption' => 'Contoh foto kegiatan '.($i + 1), 'sort_order' => $i]);
            }
        }

        Storage::disk('public')->put('downloads/contoh-panduan.txt', "Contoh dokumen. Ganti melalui panel admin.\n");
        Download::query()->firstOrCreate(['title' => 'Contoh Panduan Akademik'], [
            'category' => 'Panduan', 'file' => 'downloads/contoh-panduan.txt', 'file_name' => 'contoh-panduan.txt', 'file_size' => 44,
        ]);
    }

    /** Gunakan ilustrasi lokal untuk konten contoh; gradasi sebagai cadangan. */
    private function makeImage(string $path, int $seed): ?string
    {
        $illustrations = ['campus.webp', 'campus-life.webp', 'graduation.webp'];
        $illustration = public_path('images/'.$illustrations[$seed % count($illustrations)]);

        if (is_file($illustration) && function_exists('imagecreatefromwebp')) {
            $image = imagecreatefromwebp($illustration);
            if ($image !== false) {
                ob_start();
                imagejpeg($image, null, 85);
                Storage::disk('public')->put($path, ob_get_clean());
                imagedestroy($image);

                return $path;
            }
        }

        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $palettes = [[12, 59, 110], [232, 163, 23], [21, 94, 117], [120, 53, 15], [30, 64, 175], [22, 101, 52], [91, 33, 182], [190, 18, 60]];
        [$r1, $g1, $b1] = $palettes[$seed % count($palettes)];
        [$r2, $g2, $b2] = $palettes[($seed + 3) % count($palettes)];

        $w = 1200;
        $h = 800;
        $img = imagecreatetruecolor($w, $h);
        for ($y = 0; $y < $h; $y++) {
            $t = $y / $h;
            $color = imagecolorallocate($img, (int) ($r1 + ($r2 - $r1) * $t), (int) ($g1 + ($g2 - $g1) * $t), (int) ($b1 + ($b2 - $b1) * $t));
            imageline($img, 0, $y, $w, $y, $color);
        }
        $white = imagecolorallocatealpha($img, 255, 255, 255, 100);
        for ($i = 0; $i < 6; $i++) {
            imagefilledellipse($img, ($seed * 137 + $i * 211) % $w, ($seed * 89 + $i * 157) % $h, 260 + $i * 30, 260 + $i * 30, $white);
        }

        ob_start();
        imagejpeg($img, null, 82);
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }
}
