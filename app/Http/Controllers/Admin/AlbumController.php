<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumRequest;
use App\Models\Album;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Album::class);

        $albums = Album::query()
            ->with('cover')
            ->withCount('photos')
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latest('event_date')->latest()
            ->paginate(12)->withQueryString();

        return view('admin.albums.index', compact('albums'));
    }

    public function create(): View
    {
        $this->authorize('create', Album::class);

        return view('admin.albums.form', ['album' => new Album(['is_published' => true, 'event_date' => today()])]);
    }

    public function store(AlbumRequest $request): RedirectResponse
    {
        $album = Album::create($request->safe()->except('photos'));
        $album->addPhotos($request->file('photos', []));

        return redirect()->route('admin.albums.edit', $album)->with('success', 'Album dibuat. Tambah atau atur foto di bawah.');
    }

    public function edit(Album $album): View
    {
        $this->authorize('update', $album);

        return view('admin.albums.form', ['album' => $album->load('photos')]);
    }

    public function update(AlbumRequest $request, Album $album): RedirectResponse
    {
        $album->update($request->safe()->except('photos'));
        $album->addPhotos($request->file('photos', []));

        return back()->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $this->authorize('delete', $album);

        $album->photos->each(fn ($photo) => $this->deleteFile($photo->image));
        $album->delete();

        return back()->with('success', 'Album beserta fotonya dihapus.');
    }
}
