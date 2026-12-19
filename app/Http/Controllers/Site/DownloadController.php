<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function index(Request $request): View
    {
        $downloads = Download::query()
            ->published()
            ->when($request->query('kategori'), fn ($q, $cat) => $q->where('category', $cat))
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latest()
            ->paginate(15)->withQueryString();

        $categories = Download::query()->published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('site.downloads', compact('downloads', 'categories'));
    }

    public function file(Download $download): StreamedResponse
    {
        abort_unless($download->is_published && Storage::disk('public')->exists($download->file), 404);

        Download::query()->whereKey($download->id)->increment('download_count');

        $name = $download->file_name ?: $download->slug.'.'.strtolower($download->extension());

        return Storage::disk('public')->download($download->file, $name);
    }
}
