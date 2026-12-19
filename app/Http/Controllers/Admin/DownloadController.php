<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DownloadRequest;
use App\Models\Download;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DownloadController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Download::class);

        $downloads = Download::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latest()
            ->paginate(15)->withQueryString();

        return view('admin.downloads.index', compact('downloads'));
    }

    public function create(): View
    {
        $this->authorize('create', Download::class);

        return view('admin.downloads.form', ['download' => new Download(['is_published' => true]), 'categories' => $this->categories()]);
    }

    public function store(DownloadRequest $request): RedirectResponse
    {
        Download::create($this->payload($request));

        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(Download $download): View
    {
        $this->authorize('update', $download);

        return view('admin.downloads.form', ['download' => $download, 'categories' => $this->categories()]);
    }

    public function update(DownloadRequest $request, Download $download): RedirectResponse
    {
        $download->update($this->payload($request, $download));

        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        $this->authorize('delete', $download);

        $this->deleteModelFiles($download, ['file']);
        $download->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }

    private function payload(DownloadRequest $request, ?Download $download = null): array
    {
        $data = $request->safe()->except('file');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file'] = $this->syncUpload($request, 'file', 'downloads', $download?->file);
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        return $data;
    }

    private function categories(): array
    {
        return Download::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category')->all();
    }
}
