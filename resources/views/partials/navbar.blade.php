@php($pmb = $site->pmb())
<header x-data="siteNavigation"
        x-init="scrolled = window.scrollY > 8"
        @scroll.window="scrolled = window.scrollY > 8"
        @keydown.escape.window="mobile = false; search = false"
        @keydown.tab="trapFocus($event)"
        class="campus-nav sticky top-0 z-50">
    <div :class="scrolled ? 'shadow-lg shadow-slate-900/5 bg-white/90' : 'bg-white'" class="border-b border-slate-200/70 backdrop-blur-lg transition">
        <div class="container-site nav-inner flex h-[72px] items-center justify-between gap-4 lg:h-20">
            <x-site-logo class="max-w-[70%] lg:max-w-[300px]" />

            {{-- Menu desktop --}}
            <nav class="desktop-nav hidden items-center gap-0.5 xl:flex" aria-label="Menu utama">
                <a href="{{ route('home') }}" @class(['whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold transition', 'text-primary bg-primary-50' => request()->routeIs('home'), 'text-slate-700 hover:text-primary' => ! request()->routeIs('home')])>Beranda</a>

                @foreach ($navigation as $key => $group)
                    @php($groupActive = request()->is($key.'/*'))
                    <div class="relative" x-data="{ open: false }" @keydown.escape.stop="open = false" @mouseenter="open = true" @mouseleave="open = false" @focusout="if (! $el.contains($event.relatedTarget)) open = false">
                        <button type="button" @click="open = ! open" :aria-expanded="open"
                                @class(['flex items-center gap-1 whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold transition', 'text-primary bg-primary-50' => $groupActive, 'text-slate-700 hover:text-primary' => ! $groupActive])>
                            {{ $group['label'] }}
                            @svg('heroicon-m-chevron-down', 'size-4 opacity-60 transition', [':class' => "open && 'rotate-180'"])
                        </button>
                        <div x-cloak x-show="open"
                             x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="absolute top-full left-1/2 w-72 -translate-x-1/2 pt-3">
                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl shadow-slate-900/10">
                                <div class="flex items-center gap-2 px-3 pt-2 pb-3 text-xs font-bold tracking-wider text-slate-400 uppercase">
                                    @svg('heroicon-o-'.$group['icon'], 'size-4 text-accent') {{ $group['label'] }}
                                </div>
                                @foreach ($group['items'] as $item)
                                    <a href="{{ $item['url'] }}" class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-primary-50 hover:text-primary">
                                        {{ $item['label'] }}
                                        @svg('heroicon-m-arrow-right', 'size-4 -translate-x-1 opacity-0 transition group-hover:translate-x-0 group-hover:opacity-100')
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('pmb') }}" @class(['whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold transition', 'text-primary bg-primary-50' => request()->routeIs('pmb'), 'text-slate-700 hover:text-primary' => ! request()->routeIs('pmb')])>PMB</a>
                <a href="{{ route('contact') }}" @class(['whitespace-nowrap rounded-full px-3 py-2 text-sm font-semibold transition', 'text-primary bg-primary-50' => request()->routeIs('contact'), 'text-slate-700 hover:text-primary' => ! request()->routeIs('contact')])>Kontak</a>
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" @click="search = true" :aria-expanded="search" class="grid size-10 place-items-center rounded-full text-slate-600 transition hover:bg-slate-100 hover:text-primary" aria-label="Cari">
                    @svg('heroicon-o-magnifying-glass', 'size-5')
                </button>
                <a href="{{ route('pmb') }}" class="nav-register btn btn-accent hidden sm:inline-flex">
                    @if ($pmb['open'])
                        <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-current opacity-60"></span><span class="relative inline-flex size-2 rounded-full bg-current"></span></span>
                    @endif
                    {{ $pmb['open'] ? 'Daftar Sekarang' : 'Pendaftaran' }} @svg('heroicon-m-arrow-up-right', 'size-4')
                </a>
                <button type="button" @click="mobile = true" :aria-expanded="mobile" class="grid size-10 place-items-center rounded-full text-slate-700 hover:bg-slate-100 xl:hidden" aria-label="Buka menu">
                    @svg('heroicon-o-bars-3', 'size-6')
                </button>
            </div>
        </div>
    </div>

    {{-- Pencarian --}}
    <div x-cloak x-show="search" x-transition.opacity role="dialog" aria-modal="true" aria-label="Pencarian situs" x-ref="searchDialog" class="fixed inset-0 z-[60] bg-primary-950/70 backdrop-blur-sm" @click.self="search = false">
        <div x-show="search" x-transition class="container-site pt-24">
            <form action="{{ route('search') }}" method="GET" class="mx-auto max-w-2xl" role="search">
                <label for="site-search" class="sr-only">Cari di situs</label>
                <div class="flex items-center gap-3 rounded-2xl bg-white p-2 pl-5 shadow-2xl">
                    @svg('heroicon-o-magnifying-glass', 'size-6 shrink-0 text-slate-400')
                    <input x-ref="searchInput" id="site-search" type="search" name="q" minlength="3" required placeholder="Cari berita, pengumuman, program studi…" class="w-full border-0 bg-transparent py-3 text-lg focus:ring-0">
                    <button class="btn btn-primary shrink-0">Cari</button>
                </div>
                <button type="button" @click="search = false" class="mx-auto mt-4 flex items-center gap-2 text-xs text-white/80">@svg('heroicon-o-x-mark', 'size-4') Tutup pencarian</button>
                <p class="mt-3 text-center text-sm text-white/70">Tekan <kbd class="rounded bg-white/15 px-1.5 py-0.5 font-sans">Esc</kbd> untuk menutup</p>
            </form>
        </div>
    </div>

    {{-- Menu HP (slide) --}}
    <div x-cloak x-show="mobile" class="fixed inset-0 z-[70] xl:hidden" role="dialog" aria-modal="true" aria-label="Menu" x-ref="mobileDialog">
        <div x-show="mobile" x-transition.opacity class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" @click="mobile = false"></div>
        <div x-show="mobile"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <x-site-logo compact />
                <button type="button" x-ref="mobileClose" @click="mobile = false" class="grid size-10 place-items-center rounded-full hover:bg-slate-100" aria-label="Tutup menu">
                    @svg('heroicon-o-x-mark', 'size-6')
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 py-4" x-data="{ openGroup: null }">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold text-slate-800 hover:bg-slate-50">@svg('heroicon-o-home', 'size-5 text-primary') Beranda</a>
                @foreach ($navigation as $key => $group)
                    <div>
                        <button type="button" @click="openGroup = openGroup === '{{ $key }}' ? null : '{{ $key }}'" class="flex w-full items-center justify-between rounded-xl px-3 py-3 font-semibold text-slate-800 hover:bg-slate-50" :aria-expanded="openGroup === '{{ $key }}'">
                            <span class="flex items-center gap-3">@svg('heroicon-o-'.$group['icon'], 'size-5 text-primary') {{ $group['label'] }}</span>
                            @svg('heroicon-m-chevron-down', 'size-5 text-slate-400 transition', [':class' => "openGroup === '{$key}' && 'rotate-180'"])
                        </button>
                        <div x-show="openGroup === '{{ $key }}'" x-collapse.duration.200ms class="ml-6 border-l-2 border-primary-100 pl-3">
                            @foreach ($group['items'] as $item)
                                <a href="{{ $item['url'] }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-primary-50 hover:text-primary">{{ $item['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('pmb') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold text-slate-800 hover:bg-slate-50">@svg('heroicon-o-user-plus', 'size-5 text-primary') PMB</a>
                <a href="{{ route('contact') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold text-slate-800 hover:bg-slate-50">@svg('heroicon-o-chat-bubble-left-right', 'size-5 text-primary') Kontak</a>
            </nav>
            <div class="border-t border-slate-100 p-5">
                <a href="{{ route('pmb') }}" class="btn btn-accent btn-lg w-full">{{ $pmb['open'] ? 'Daftar Sekarang' : 'Informasi Pendaftaran' }}</a>
                @if ($site->get('email'))
                    <p class="mt-3 text-center text-xs text-slate-500">{{ $site->get('email') }}</p>
                @endif
            </div>
        </div>
    </div>
</header>
