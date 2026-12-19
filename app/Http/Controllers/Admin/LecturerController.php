<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LecturerRequest;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LecturerController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Lecturer::class);

        $lecturers = Lecturer::query()
            ->with('studyProgram')
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('nidn', 'like', "%{$term}%")))
            ->when($request->query('program'), fn ($q, $id) => $q->where('study_program_id', $id))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.lecturers.index', ['lecturers' => $lecturers, 'programs' => StudyProgram::options()]);
    }

    public function create(): View
    {
        $this->authorize('create', Lecturer::class);

        return view('admin.lecturers.form', ['lecturer' => new Lecturer(['is_active' => true]), 'programs' => StudyProgram::options()]);
    }

    public function store(LecturerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $this->syncUpload($request, 'photo', 'lecturers');

        Lecturer::create($data);

        return redirect()->route('admin.lecturers.index')->with('success', 'Data dosen ditambahkan.');
    }

    public function edit(Lecturer $lecturer): View
    {
        $this->authorize('update', $lecturer);

        return view('admin.lecturers.form', ['lecturer' => $lecturer, 'programs' => StudyProgram::options()]);
    }

    public function update(LecturerRequest $request, Lecturer $lecturer): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $this->syncUpload($request, 'photo', 'lecturers', $lecturer->photo);

        $lecturer->update($data);

        return redirect()->route('admin.lecturers.index')->with('success', 'Data dosen diperbarui.');
    }

    public function destroy(Lecturer $lecturer): RedirectResponse
    {
        $this->authorize('delete', $lecturer);

        $this->deleteModelFiles($lecturer, ['photo']);
        $lecturer->delete();

        return back()->with('success', 'Data dosen dihapus.');
    }
}
