<?php

namespace App\View\Components;

use App\Services\NavigationService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/** Kerangka halaman dalam satu grup menu: konten + sidebar menu grup. */
class SectionLayout extends Component
{
    public array $group;

    public function __construct(
        NavigationService $navigation,
        public string $section,
        public ?string $active = null,
    ) {
        $this->group = $navigation->menu()[$section] ?? ['label' => '', 'icon' => 'squares-2x2', 'items' => []];
    }

    public function render(): View
    {
        return view('components.section-layout');
    }
}
