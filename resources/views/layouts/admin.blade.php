<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="editor-upload-url" content="{{ route('admin.editor.upload') }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dasbor') — Admin {{ $site->get('site_short_name') ?: $site->get('site_name') }}</title>
    @if ($site->asset('favicon'))
        <link rel="icon" href="{{ $site->asset('favicon') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    <style>{!! $site->brandCss() !!}</style>
</head>
<body class="admin-shell bg-slate-100/70" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    @php
        $menu = [
            ['label' => 'Dasbor', 'icon' => 'squares-2x2', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
            ['heading' => 'Konten'],
            ['label' => 'Halaman', 'icon' => 'document-text', 'route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'can' => ['viewAny', \App\Models\Page::class]],
            ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'can' => ['viewAny', \App\Models\Post::class]],
            ['label' => 'Kategori Berita', 'icon' => 'tag', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'can' => ['viewAny', \App\Models\Category::class]],
            ['label' => 'Pengumuman', 'icon' => 'megaphone', 'route' => 'admin.announcements.index', 'match' => 'admin.announcements.*', 'can' => ['viewAny', \App\Models\Announcement::class]],
            ['label' => 'Agenda', 'icon' => 'calendar-days', 'route' => 'admin.agendas.index', 'match' => 'admin.agendas.*', 'can' => ['viewAny', \App\Models\Agenda::class]],
            ['label' => 'Galeri', 'icon' => 'photo', 'route' => 'admin.albums.index', 'match' => 'admin.albums.*', 'can' => ['viewAny', \App\Models\Album::class]],
            ['label' => 'Download', 'icon' => 'document-arrow-down', 'route' => 'admin.downloads.index', 'match' => 'admin.downloads.*', 'can' => ['viewAny', \App\Models\Download::class]],
            ['heading' => 'Akademik'],
            ['label' => 'Program Studi', 'icon' => 'academic-cap', 'route' => 'admin.study-programs.index', 'match' => 'admin.study-programs.*', 'can' => ['viewAny', \App\Models\StudyProgram::class]],
            ['label' => 'Dosen', 'icon' => 'users', 'route' => 'admin.lecturers.index', 'match' => 'admin.lecturers.*', 'can' => ['viewAny', \App\Models\Lecturer::class]],
            ['label' => 'Kalender Akademik', 'icon' => 'calendar', 'route' => 'admin.calendars.index', 'match' => 'admin.calendars.*', 'can' => ['viewAny', \App\Models\AcademicCalendar::class]],
            ['label' => 'Pimpinan', 'icon' => 'user-circle', 'route' => 'admin.leaders.index', 'match' => 'admin.leaders.*', 'can' => ['viewAny', \App\Models\Leader::class]],
            ['label' => 'Prestasi', 'icon' => 'trophy', 'route' => 'admin.achievements.index', 'match' => 'admin.achievements.*', 'can' => ['viewAny', \App\Models\Achievement::class]],
            ['heading' => 'Lainnya'],
            ['label' => 'Pesan Masuk', 'icon' => 'inbox', 'route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'can' => ['viewAny', \App\Models\ContactMessage::class], 'badge' => $unreadMessages ?? 0],
            ['label' => 'Pengguna', 'icon' => 'user-group', 'route' => 'admin.users.index', 'match' => 'admin.users.*', 'can' => ['viewAny', \App\Models\User::class]],
            ['label' => 'Pengaturan', 'icon' => 'cog-6-tooth', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'can' => ['manage-settings', null]],
        ];
    @endphp

    {{-- Sidebar --}}
    <div x-cloak x-show="sidebar" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" @click="sidebar = false"></div>
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-primary-950 text-white/70 transition-transform lg:translate-x-0">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
            @if ($site->asset('logo'))
                <img src="{{ $site->asset('logo') }}" alt="" class="h-8 w-auto">
            @else
                <span class="grid size-8 place-items-center rounded-lg bg-accent text-xs font-bold text-on-accent">{{ $site->initials() }}</span>
            @endif
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-semibold text-white">{{ $site->get('site_short_name') ?: $site->get('site_name') }}</p>
                <p class="text-[11px] text-white/50">Panel Admin</p>
            </div>
        </div>
        <nav class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4 text-sm">
            @foreach ($menu as $item)
                @if (isset($item['heading']))
                    <p class="px-3 pt-5 pb-2 text-[11px] font-semibold tracking-wider text-white/40 uppercase">{{ $item['heading'] }}</p>
                @elseif (! isset($item['can']) || auth()->user()->can($item['can'][0], $item['can'][1]))
                    @php($active = request()->routeIs($item['match']))
                    <a href="{{ route($item['route']) }}" @class(['flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition', 'admin-menu-active' => $active, 'hover:bg-white/5 hover:text-white' => ! $active])>
                        @svg('heroicon-o-'.$item['icon'], 'size-5')
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full bg-accent px-2 py-0.5 text-[11px] font-bold text-on-accent">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
        <a href="{{ route('home') }}" target="_blank" class="m-3 flex items-center justify-center gap-2 rounded-lg border border-white/10 px-3 py-2 text-sm hover:bg-white/5 hover:text-white">
            @svg('heroicon-o-globe-alt', 'size-4') Lihat situs
        </a>
    </aside>

    <div class="lg:pl-64">
        <header class="admin-topbar sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <button type="button" @click="sidebar = true" class="grid size-9 place-items-center rounded-lg text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                @svg('heroicon-o-bars-3', 'size-6')
            </button>
            <p class="hidden text-sm text-slate-500 lg:block">{{ now()->translatedFormat('l, d F Y') }}</p>
            <div class="flex items-center gap-2" x-data="{ open: false }">
                <div class="relative">
                    <button type="button" @click="open = ! open" @click.outside="open = false" class="flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-slate-100">
                        <span class="grid size-8 place-items-center rounded-full bg-primary text-xs font-bold text-on-primary">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-500">{{ \App\Models\User::ROLES[auth()->user()->role] ?? auth()->user()->role }}</span>
                        </span>
                        @svg('heroicon-m-chevron-down', 'size-4 text-slate-400')
                    </button>
                    <div x-cloak x-show="open" x-transition class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 text-sm shadow-lg">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-slate-50">@svg('heroicon-o-user', 'size-4') Profil saya</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="flex w-full items-center gap-2 px-4 py-2 text-left text-red-600 hover:bg-red-50">@svg('heroicon-o-arrow-right-start-on-rectangle', 'size-4') Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="admin-content p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    <span class="flex items-center gap-2">@svg('heroicon-o-check-circle', 'size-5') {{ session('success') }}</span>
                    <button type="button" @click="show = false" aria-label="Tutup">@svg('heroicon-o-x-mark', 'size-4')</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <p class="flex items-center gap-2 font-semibold">@svg('heroicon-o-exclamation-triangle', 'size-5') Periksa kembali isian Anda:</p>
                    <ul class="mt-1 list-disc pl-10">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
