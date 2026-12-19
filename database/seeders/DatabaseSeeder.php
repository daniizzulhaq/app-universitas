<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data wajib: akun admin, halaman statis menu, kategori berita.
     * Contoh konten (opsional): php artisan db:seed --class=DemoSeeder
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            PageSeeder::class,
            CategorySeeder::class,
        ]);
    }
}
