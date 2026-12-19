<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\View\View;

class PmbController extends Controller
{
    public function __invoke(): View
    {
        return view('site.pmb', [
            'programs' => StudyProgram::query()->active()->ordered()->get(),
            // Konten tambahan opsional (alur, syarat, biaya) dikelola di admin: section "pmb".
            'pages' => Page::query()->published()->where('section', 'pmb')->orderBy('sort_order')->get(),
        ]);
    }
}
