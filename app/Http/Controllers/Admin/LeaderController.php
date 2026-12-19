<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LeaderRequest;
use App\Models\Leader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeaderController extends Controller
{
    use SyncsUploads;

    public function index(): View
    {
        $this->authorize('viewAny', Leader::class);

        return view('admin.leaders.index', ['leaders' => Leader::query()->orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        $this->authorize('create', Leader::class);

        return view('admin.leaders.form', ['leader' => new Leader(['sort_order' => (int) Leader::max('sort_order') + 1])]);
    }

    public function store(LeaderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $this->syncUpload($request, 'photo', 'leaders');

        Leader::create($data);

        return redirect()->route('admin.leaders.index')->with('success', 'Data pimpinan ditambahkan.');
    }

    public function edit(Leader $leader): View
    {
        $this->authorize('update', $leader);

        return view('admin.leaders.form', compact('leader'));
    }

    public function update(LeaderRequest $request, Leader $leader): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $this->syncUpload($request, 'photo', 'leaders', $leader->photo);

        $leader->update($data);

        return redirect()->route('admin.leaders.index')->with('success', 'Data pimpinan diperbarui.');
    }

    public function destroy(Leader $leader): RedirectResponse
    {
        $this->authorize('delete', $leader);

        $this->deleteModelFiles($leader, ['photo']);
        $leader->delete();

        return back()->with('success', 'Data pimpinan dihapus.');
    }
}
