<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoStoreRequest;
use App\Http\Requests\Admin\PhotoUpdateRequest;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;

class PhotoController extends Controller
{
    use SyncsUploads;

    public function store(PhotoStoreRequest $request, Album $album): RedirectResponse
    {
        $album->addPhotos($request->file('photos'));

        return back()->with('success', 'Foto ditambahkan.');
    }

    public function update(PhotoUpdateRequest $request, Photo $photo): RedirectResponse
    {
        $photo->update($request->validated());

        return back()->with('success', 'Keterangan foto disimpan.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $this->authorize('update', $photo->album);

        $this->deleteFile($photo->image);
        $photo->delete();

        return back()->with('success', 'Foto dihapus.');
    }
}
