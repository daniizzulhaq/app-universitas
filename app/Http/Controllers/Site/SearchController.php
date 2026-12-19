<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Download;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = Str::limit(trim((string) $request->query('q')), 100, '');
        $results = collect();

        if (mb_strlen($term) >= 3) {
            $like = '%'.addcslashes($term, '%_\\').'%';

            $results = collect()
                ->concat(Post::query()->published()->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('content', 'like', $like))
                    ->latestPublished()->take(10)->get()
                    ->map(fn (Post $p) => ['type' => 'Berita', 'title' => $p->title, 'url' => route('posts.show', $p), 'summary' => $p->summary(), 'date' => $p->published_at]))
                ->concat(Announcement::query()->published()->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('content', 'like', $like))
                    ->latest('published_at')->take(10)->get()
                    ->map(fn (Announcement $a) => ['type' => 'Pengumuman', 'title' => $a->title, 'url' => route('announcements.show', $a), 'summary' => $a->summary(), 'date' => $a->published_at]))
                ->concat(Page::query()->published()->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('content', 'like', $like))
                    ->take(10)->get()
                    ->map(fn (Page $p) => ['type' => 'Halaman', 'title' => $p->title, 'url' => $p->url(), 'summary' => $p->excerpt ?: Str::limit(strip_tags((string) $p->content), 160), 'date' => null]))
                ->concat(StudyProgram::query()->active()->where('name', 'like', $like)->get()
                    ->map(fn (StudyProgram $s) => ['type' => 'Program Studi', 'title' => $s->fullName(), 'url' => route('programs.show', $s), 'summary' => $s->excerpt, 'date' => null]))
                ->concat(Download::query()->published()->where('title', 'like', $like)->take(10)->get()
                    ->map(fn (Download $d) => ['type' => 'Dokumen', 'title' => $d->title, 'url' => route('downloads.file', $d), 'summary' => $d->description, 'date' => $d->created_at]));
        }

        return view('site.search', ['term' => $term, 'results' => $results]);
    }
}
