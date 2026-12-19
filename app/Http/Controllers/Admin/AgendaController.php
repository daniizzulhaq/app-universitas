<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AgendaRequest;
use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Agenda::class);

        $agendas = Agenda::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->orderByDesc('start_at')
            ->paginate(15)->withQueryString();

        return view('admin.agendas.index', compact('agendas'));
    }

    public function create(): View
    {
        $this->authorize('create', Agenda::class);

        return view('admin.agendas.form', ['agenda' => new Agenda(['is_published' => true])]);
    }

    public function store(AgendaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'agendas');

        Agenda::create($data);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda berhasil dibuat.');
    }

    public function edit(Agenda $agenda): View
    {
        $this->authorize('update', $agenda);

        return view('admin.agendas.form', compact('agenda'));
    }

    public function update(AgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'agendas', $agenda->image);

        $agenda->update($data);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $this->authorize('delete', $agenda);

        $this->deleteModelFiles($agenda, ['image']);
        $agenda->delete();

        return back()->with('success', 'Agenda dihapus.');
    }
}
