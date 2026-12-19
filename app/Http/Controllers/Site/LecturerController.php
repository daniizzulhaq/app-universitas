<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LecturerController extends Controller
{
    public function __invoke(Request $request): View
    {
        $lecturers = Lecturer::query()
            ->active()
            ->with('studyProgram')
            ->when($request->query('prodi'), fn ($q, $slug) => $q->whereHas('studyProgram', fn ($q) => $q->where('slug', $slug)))
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('expertise', 'like', "%{$term}%")))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(24)->withQueryString();

        return view('site.lecturers', [
            'lecturers' => $lecturers,
            'programs' => StudyProgram::query()->active()->ordered()->get(['id', 'name', 'slug', 'degree']),
        ]);
    }
}
