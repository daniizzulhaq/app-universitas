<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Services\SettingService;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function editor(): User
    {
        return User::factory()->create(['role' => User::ROLE_EDITOR]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'a@kampus.test', 'password' => 'Rahasia123', 'role' => 'admin']);

        $this->post('/admin/login', ['email' => 'a@kampus.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'a@kampus.test', 'password' => 'Rahasia123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create(['email' => 'b@kampus.test', 'password' => 'Rahasia123', 'is_active' => false]);

        $this->post('/admin/login', ['email' => 'b@kampus.test', 'password' => 'Rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_every_admin_screen_renders(): void
    {
        Storage::fake('public');
        $this->seed(DemoSeeder::class);
        $this->actingAs($this->admin());

        $routes = ['dashboard', 'profile.edit', 'settings.edit', 'pages.index', 'pages.create', 'posts.index', 'posts.create',
            'categories.index', 'announcements.index', 'announcements.create', 'agendas.index', 'agendas.create',
            'albums.index', 'albums.create', 'downloads.index', 'downloads.create', 'study-programs.index',
            'study-programs.create', 'lecturers.index', 'lecturers.create', 'leaders.index', 'leaders.create',
            'calendars.index', 'calendars.create', 'achievements.index', 'achievements.create', 'messages.index',
            'users.index', 'users.create'];

        foreach ($routes as $route) {
            $this->get(route("admin.{$route}"))->assertOk();
        }

        foreach (array_keys(config('settings.groups')) as $group) {
            $this->get(route('admin.settings.edit', $group))->assertOk();
        }

        $this->get(route('admin.posts.edit', Post::first()))->assertOk();
        $this->get(route('admin.pages.edit', Page::first()))->assertOk();
        $this->get(route('admin.albums.edit', Album::first()))->assertOk();
    }

    public function test_post_create_sanitizes_html_and_generates_unique_slug(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $payload = [
            'title' => 'Berita Penting',
            'content' => '<div>Halo<script>alert(1)</script><img src="/x.jpg" onerror="hack()"></div>',
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('cover.jpg'),
        ];

        $this->post(route('admin.posts.store'), $payload)->assertRedirect(route('admin.posts.index'));
        $this->post(route('admin.posts.store'), array_merge($payload, ['image' => null]))->assertRedirect();

        $posts = Post::orderBy('id')->get();
        $this->assertSame(['berita-penting', 'berita-penting-2'], $posts->pluck('slug')->all());
        $this->assertStringNotContainsString('<script', $posts[0]->content);
        $this->assertStringNotContainsString('onerror', $posts[0]->content);
        Storage::disk('public')->assertExists($posts[0]->image);
    }

    public function test_settings_update_and_cache_flush(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->put(route('admin.settings.update', 'identitas'), ['site_name' => 'Universitas Contoh', 'npsn' => '123456'])->assertRedirect();
        $this->put(route('admin.settings.update', 'tampilan'), ['color_primary' => '#112233', 'color_accent' => '#ffcc00', 'logo' => UploadedFile::fake()->image('logo.png')])->assertRedirect();
        $this->put(route('admin.settings.update', 'kontak'), ['maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=abc"></iframe>'])->assertRedirect();

        $settings = app(SettingService::class);
        $settings->flush();
        $this->assertSame('Universitas Contoh', $settings->get('site_name'));
        $this->assertSame('https://www.google.com/maps/embed?pb=abc', $settings->get('maps_embed'));

        $this->get('/')->assertSee('Universitas Contoh')->assertSee('--brand-primary:#112233', false);
    }

    public function test_settings_reject_invalid_color_and_non_google_map(): void
    {
        $this->actingAs($this->admin());

        $this->put(route('admin.settings.update', 'tampilan'), ['color_primary' => 'red', 'color_accent' => '#ffcc00'])->assertSessionHasErrors('color_primary');
        $this->put(route('admin.settings.update', 'kontak'), ['maps_embed' => '<iframe src="https://evil.example/maps"></iframe>']);
        $this->assertNull(app(SettingService::class)->get('maps_embed'));
    }

    public function test_editor_cannot_access_settings_or_users(): void
    {
        $this->actingAs($this->editor());

        $this->get(route('admin.settings.edit'))->assertForbidden();
        $this->put(route('admin.settings.update', 'identitas'), ['site_name' => 'X'])->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.posts.index'))->assertOk();
    }

    public function test_editor_cannot_delete_pages_but_admin_can(): void
    {
        $page = Page::create(['section' => 'profil', 'title' => 'Uji']);

        $this->actingAs($this->editor())->delete(route('admin.pages.destroy', $page))->assertForbidden();
        $this->actingAs($this->admin())->delete(route('admin.pages.destroy', $page))->assertRedirect();
        $this->assertModelMissing($page);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
    }

    public function test_page_slug_unique_per_section(): void
    {
        $a = Page::create(['section' => 'profil', 'title' => 'Sejarah']);
        $b = Page::create(['section' => 'akademik', 'title' => 'Sejarah']);
        $c = Page::create(['section' => 'profil', 'title' => 'Sejarah']);

        $this->assertSame('sejarah', $a->slug);
        $this->assertSame('sejarah', $b->slug);
        $this->assertSame('sejarah-2', $c->slug);
    }

    public function test_new_static_page_appears_in_menu(): void
    {
        $this->actingAs($this->admin())->post(route('admin.pages.store'), [
            'section' => 'profil', 'title' => 'Fasilitas Kampus', 'is_published' => '1',
        ])->assertRedirect();

        $this->get('/profil/fasilitas-kampus')->assertOk();
        $this->get('/')->assertSee('Fasilitas Kampus');
    }
}
