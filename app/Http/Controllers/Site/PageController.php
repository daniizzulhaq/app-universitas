<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

/** Halaman statis: /{section}/{slug}. */
class PageController extends Controller
{
    public function __invoke(string $section, string $slug): View
    {
        $page = Page::query()->published()->where('section', $section)->where('slug', $slug)->first();

        // Halaman bawaan menu yang belum diisi tetap tampil rapi, bukan 404.
        $configured = collect(config("navigation.{$section}.items", []))->firstWhere('slug', $slug);
        abort_if(! $page && ! $configured, 404);

        return view('site.page', [
            'page' => $page,
            'title' => $page->title ?? $configured['label'],
            'section' => $section,
            'activeKey' => "page:{$section}/{$slug}",
        ]);
    }
}
