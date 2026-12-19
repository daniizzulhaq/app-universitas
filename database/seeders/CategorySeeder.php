<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Akademik', 'Kemahasiswaan', 'Penelitian', 'Pengabdian', 'Kerja Sama', 'Kampus'] as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }
    }
}
