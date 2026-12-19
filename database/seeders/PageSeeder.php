<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Membuat halaman statis untuk setiap item menu bertipe "page" (lihat config/navigation.php)
 * dengan isi kerangka netral yang tinggal diganti dari panel admin.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('navigation') as $section => $group) {
            $order = 0;

            foreach ($group['items'] as $item) {
                $order++;

                if ($item['type'] !== 'page') {
                    continue;
                }

                Page::query()->firstOrCreate(
                    ['section' => $section, 'slug' => $item['slug']],
                    [
                        'title' => $item['label'],
                        'excerpt' => null,
                        'content' => null, // halaman publik menampilkan "Konten sedang disiapkan"
                        'sort_order' => $order,
                        'is_published' => true,
                    ],
                );
            }
        }

        foreach ([['alur-pendaftaran', 'Alur Pendaftaran'], ['persyaratan', 'Persyaratan'], ['biaya-kuliah', 'Biaya Kuliah']] as $i => [$slug, $title]) {
            Page::query()->firstOrCreate(
                ['section' => 'pmb', 'slug' => $slug],
                ['title' => $title, 'content' => $this->placeholder($title), 'sort_order' => $i + 1, 'is_published' => true],
            );
        }
    }

    private function placeholder(string $title): string
    {
        return '<div>Halaman <strong>'.e($title).'</strong> belum diisi. Silakan perbarui konten ini melalui panel admin pada menu <em>Halaman</em>.</div>';
    }
}
