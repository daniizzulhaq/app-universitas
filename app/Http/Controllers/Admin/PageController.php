<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\NavigationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use SyncsUploads;

    public function __construct(private readonly NavigationService $navigation) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $pages = Page::query()
            ->when($request->query('section'), fn ($q, $section) => $q->where('section', $section))
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->orderBy('section')->orderBy('sort_order')->orderBy('title')
            ->paginate(20)->withQueryString();

        return view('admin.pages.index', ['pages' => $pages, 'sections' => NavigationService::sections()]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.form', [
            'page' => new Page(['is_published' => true, 'section' => $request->query('section', 'profil')]),
            'sections' => NavigationService::sections(),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'pages');

        Page::create($data);
        $this->navigation->flush();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dibuat.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('admin.pages.form', ['page' => $page, 'sections' => NavigationService::sections()]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'pages', $page->image);

        $page->update($data);
        $this->navigation->flush();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        $this->deleteModelFiles($page, ['image']);
        $page->delete();
        $this->navigation->flush();

        return back()->with('success', 'Halaman dihapus.');
    }
}
