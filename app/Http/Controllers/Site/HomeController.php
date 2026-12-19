<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Lecturer;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $programs = StudyProgram::query()->active()->ordered()->get();

        return view('site.home', [
            'programs' => $programs,
            'posts' => Post::query()->published()->with('category')->latestPublished()->take(6)->get(),
            'announcements' => Announcement::query()->active()->orderByDesc('is_important')->orderByDesc('published_at')->take(5)->get(),
            'agendas' => Agenda::query()->upcoming()->take(4)->get(),
            'achievements' => Achievement::query()->published()->with('studyProgram')->latest('achieved_at')->take(3)->get(),
            'photos' => Photo::query()->fromPublishedAlbums()->with('album')->latest()->take(6)->get(),
            'about' => Page::query()->published()->where('section', 'profil')->where('slug', 'tentang')->first(),
            'lecturerCount' => Lecturer::query()->active()->count(),
        ]);
    }
}
