<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Download;
use App\Models\Post;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_with_empty_database_and_fallbacks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Nama Universitas')
            ->assertSee('Belum ada pengumuman aktif')
            ->assertSee('Belum ada agenda mendatang');
    }

    public function test_all_public_pages_render_with_demo_content(): void
    {
        Storage::fake('public');
        $this->seed(DemoSeeder::class);

        $urls = [
            '/', '/profil/tentang', '/profil/pimpinan', '/akademik/program-studi', '/akademik/dosen',
            '/akademik/kalender-akademik', '/tri-dharma/penelitian', '/kemahasiswaan/prestasi',
            '/informasi/berita', '/informasi/pengumuman', '/informasi/agenda', '/informasi/galeri',
            '/informasi/download', '/pmb', '/kontak', '/cari?q=kampus', '/sitemap.xml',
            route('posts.show', Post::first()), route('announcements.show', Announcement::first()),
            route('agendas.show', Agenda::first()), route('achievements.show', Achievement::first()),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unpublished_post_is_hidden(): void
    {
        $post = Post::create(['title' => 'Draf Rahasia', 'content' => '<div>x</div>', 'is_published' => false]);

        $this->get(route('posts.show', $post))->assertNotFound();
        $this->get('/informasi/berita')->assertDontSee('Draf Rahasia');
    }

    public function test_expired_announcement_not_on_home(): void
    {
        Announcement::create(['title' => 'Pengumuman Lama', 'content' => 'x', 'published_at' => now()->subMonth(), 'expires_at' => now()->subDay()]);

        $this->get('/')->assertDontSee('Pengumuman Lama')->assertSee('Belum ada pengumuman aktif');
    }

    public function test_unknown_static_page_returns_404(): void
    {
        $this->get('/profil/halaman-tidak-ada')->assertNotFound();
    }

    public function test_contact_form_stores_message_and_blocks_honeypot(): void
    {
        $data = ['name' => 'Budi', 'email' => 'budi@example.com', 'subject' => 'Tanya PMB', 'message' => 'Kapan pendaftaran dibuka?'];

        $this->post('/kontak', $data)->assertRedirect('/kontak');
        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com']);

        $this->post('/kontak', $data + ['website' => 'spam'])->assertSessionHasErrors('website');
    }

    public function test_download_increments_counter(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('downloads/a.pdf', 'pdf');
        $download = Download::create(['title' => 'Panduan', 'file' => 'downloads/a.pdf', 'file_name' => 'panduan.pdf', 'file_size' => 3]);

        $this->get(route('downloads.file', $download))->assertOk()->assertDownload('panduan.pdf');
        $this->assertSame(1, $download->fresh()->download_count);
    }
}
