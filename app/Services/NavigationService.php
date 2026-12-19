<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Throwable;

class NavigationService
{
    public const CACHE_KEY = 'site.navigation';

    private ?array $menu = null;

    /** Section yang boleh dipakai halaman statis. */
    public static function sections(): array
    {
        return collect(config('navigation'))->map(fn (array $g) => $g['label'])->all()
            + ['pmb' => 'PMB'];
    }

    /**
     * Menu lengkap: [section => ['label', 'icon', 'items' => [['label','url','key']]]]
     */
    public function menu(): array
    {
        if ($this->menu !== null) {
            return $this->menu;
        }

        try {
            $extraPages = Cache::rememberForever(self::CACHE_KEY, fn () => Page::query()
                ->published()
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get(['section', 'slug', 'title'])
                ->groupBy('section')
                ->map(fn ($pages) => $pages->map(fn (Page $p) => ['slug' => $p->slug, 'title' => $p->title])->all())
                ->all());
        } catch (Throwable) {
            $extraPages = [];
        }

        $menu = [];

        foreach (config('navigation') as $section => $group) {
            $items = [];
            $knownSlugs = [];

            foreach ($group['items'] as $item) {
                if ($item['type'] === 'page') {
                    $knownSlugs[] = $item['slug'];
                    $items[] = [
                        'label' => $item['label'],
                        'url' => route('page.show', [$section, $item['slug']]),
                        'key' => "page:{$section}/{$item['slug']}",
                    ];
                } else {
                    $items[] = [
                        'label' => $item['label'],
                        'url' => route($item['route']),
                        'key' => "route:{$item['route']}",
                    ];
                }
            }

            foreach ($extraPages[$section] ?? [] as $page) {
                if (! in_array($page['slug'], $knownSlugs, true)) {
                    $items[] = [
                        'label' => $page['title'],
                        'url' => route('page.show', [$section, $page['slug']]),
                        'key' => "page:{$section}/{$page['slug']}",
                    ];
                }
            }

            $menu[$section] = ['label' => $group['label'], 'icon' => $group['icon'], 'items' => $items];
        }

        return $this->menu = $menu;
    }

    /** Cari section yang memuat route tertentu (untuk sidebar halaman dinamis). */
    public function sectionForRoute(string $routeName): ?string
    {
        foreach (config('navigation') as $section => $group) {
            foreach ($group['items'] as $item) {
                if (($item['route'] ?? null) === $routeName) {
                    return $section;
                }
            }
        }

        return null;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->menu = null;
    }
}
