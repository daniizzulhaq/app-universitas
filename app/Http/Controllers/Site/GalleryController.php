<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = Album::query()
            ->published()
            ->has('photos')
            ->with('cover')
            ->withCount('photos')
            ->latest('event_date')->latest()
            ->paginate(12);

        return view('site.gallery.index', compact('albums'));
    }

    public function show(Album $album): View
    {
        abort_unless($album->is_published, 404);

        return view('site.gallery.show', ['album' => $album->load('photos')]);
    }
}
