<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('site.programs.index', [
            'programs' => StudyProgram::query()->active()->ordered()->withCount(['lecturers' => fn ($q) => $q->active()])->get(),
        ]);
    }

    public function show(StudyProgram $studyProgram): View
    {
        abort_unless($studyProgram->is_active, 404);

        $studyProgram->load([
            'lecturers' => fn ($q) => $q->active()->orderBy('sort_order')->orderBy('name'),
            'achievements' => fn ($q) => $q->published()->latest('achieved_at')->take(4),
        ]);

        return view('site.programs.show', [
            'program' => $studyProgram,
            'others' => StudyProgram::query()->active()->ordered()->whereKeyNot($studyProgram->id)->get(),
        ]);
    }
}
