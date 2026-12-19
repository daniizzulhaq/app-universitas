<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Services\NavigationService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(NavigationService $navigation): Response
    {
        $urls = collect([['loc' => route('home'), 'lastmod' => null]])
            ->concat(collect($navigation->menu())->flatMap(fn ($g) => $g['items'])->map(fn ($i) => ['loc' => $i['url'], 'lastmod' => null]))
            ->push(['loc' => route('pmb'), 'lastmod' => null], ['loc' => route('contact'), 'lastmod' => null])
            ->concat(StudyProgram::query()->active()->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('programs.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Post::query()->published()->latestPublished()->take(500)->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('posts.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Announcement::query()->published()->latest()->take(200)->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('announcements.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Agenda::query()->published()->latest()->take(200)->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('agendas.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Achievement::query()->published()->latest()->take(200)->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('achievements.show', $m), 'lastmod' => $m->updated_at]));

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
