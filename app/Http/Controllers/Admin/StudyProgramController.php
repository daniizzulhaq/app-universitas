<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use SyncsUploads;

    public function index(): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        return view('admin.study-programs.index', [
            'programs' => StudyProgram::query()->withCount('lecturers')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.form', ['program' => new StudyProgram(['is_active' => true, 'degree' => 'S1'])]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'programs');

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'programs', $studyProgram->image);

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);

        $this->deleteModelFiles($studyProgram, ['image']);
        $studyProgram->delete();

        return back()->with('success', 'Program studi dihapus.');
    }
}
