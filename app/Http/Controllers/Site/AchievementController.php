<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $level = in_array($request->query('tingkat'), Achievement::LEVELS, true) ? $request->query('tingkat') : null;

        $achievements = Achievement::query()
            ->published()
            ->with('studyProgram')
            ->when($level, fn ($q) => $q->where('level', $level))
            ->latest('achieved_at')->latest()
            ->paginate(12)->withQueryString();

        return view('site.achievements.index', ['achievements' => $achievements, 'level' => $level, 'levels' => Achievement::LEVELS]);
    }

    public function show(Achievement $achievement): View
    {
        abort_unless($achievement->is_published, 404);

        return view('site.achievements.show', [
            'achievement' => $achievement->load('studyProgram'),
            'others' => Achievement::query()->published()->whereKeyNot($achievement->id)->latest('achieved_at')->take(3)->get(),
        ]);
    }
}
