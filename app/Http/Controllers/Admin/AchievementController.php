<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AchievementRequest;
use App\Models\Achievement;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Achievement::class);

        $achievements = Achievement::query()
            ->with('studyProgram')
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($q) => $q->where('title', 'like', "%{$term}%")->orWhere('student_name', 'like', "%{$term}%")))
            ->latest('achieved_at')->latest()
            ->paginate(15)->withQueryString();

        return view('admin.achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        $this->authorize('create', Achievement::class);

        return view('admin.achievements.form', [
            'achievement' => new Achievement(['is_published' => true, 'achieved_at' => today()]),
            'programs' => StudyProgram::options(),
        ]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'achievements');

        Achievement::create($data);

        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        $this->authorize('update', $achievement);

        return view('admin.achievements.form', ['achievement' => $achievement, 'programs' => StudyProgram::options()]);
    }

    public function update(AchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'achievements', $achievement->image);

        $achievement->update($data);

        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->authorize('delete', $achievement);

        $this->deleteModelFiles($achievement, ['image']);
        $achievement->delete();

        return back()->with('success', 'Prestasi dihapus.');
    }
}
