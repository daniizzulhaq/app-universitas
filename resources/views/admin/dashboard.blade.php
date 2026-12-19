@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
    <div class="dashboard-welcome mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p>Ringkasan konten {{ $site->get('site_name') }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('create', \App\Models\Post::class)
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tulis berita</a>
            @endcan
            @can('create', \App\Models\Announcement::class)
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-outline rounded-lg">@svg('heroicon-o-megaphone', 'size-4') Pengumuman</a>
            @endcan
        </div>
    </div>

    @if ($needsSetup)
        @can('manage-settings')
            <div class="mb-6 flex flex-col gap-3 rounded-xl border border-accent-200 bg-accent-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-sm text-slate-800">@svg('heroicon-o-sparkles', 'size-5 text-accent-700') Identitas kampus belum diisi. Situs masih memakai nama dan logo bawaan.</p>
                <a href="{{ route('admin.settings.edit') }}" class="btn btn-accent shrink-0 rounded-lg">Atur identitas kampus</a>
            </div>
        @endcan
    @endif

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="dashboard-stat admin-card group flex items-center gap-4 p-5 transition hover:border-primary-200">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary transition group-hover:bg-primary group-hover:text-on-primary">@svg('heroicon-o-'.$stat['icon'], 'size-6')</span>
                <span>
                    <span class="block text-2xl font-bold text-slate-900">{{ $stat['value'] }}</span>
                    <span class="block text-xs text-slate-500">{{ $stat['label'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="admin-card xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">Berita terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-primary">Semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestPosts as $post)
                    <li class="flex items-center justify-between gap-4 px-5 py-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="block truncate font-medium text-slate-800 hover:text-primary">{{ $post->title }}</a>
                            <p class="text-xs text-slate-500">{{ $post->category?->name ?? 'Tanpa kategori' }} · {{ $post->published_at?->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-admin.status :active="$post->is_published" />
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500">Belum ada berita.</li>
                @endforelse
            </ul>
        </div>

        <div class="space-y-6">
            <div class="admin-card">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">Pesan masuk</h2>
                    <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-primary">Semua</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($latestMessages as $message)
                        <li>
                            <a href="{{ route('admin.messages.show', $message) }}" class="flex gap-3 px-5 py-3 hover:bg-slate-50">
                                <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-accent' => ! $message->read_at, 'bg-transparent' => $message->read_at])></span>
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold text-slate-800">{{ $message->subject }}</span>
                                    <span class="block truncate text-xs text-slate-500">{{ $message->name }} · {{ $message->created_at->diffForHumans() }}</span>
                                </span>
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pesan.</li>
                    @endforelse
                </ul>
            </div>

            <div class="admin-card">
                <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-semibold text-slate-900">Agenda mendatang</h2></div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($upcomingAgendas as $agenda)
                        <li class="px-5 py-3">
                            <a href="{{ route('admin.agendas.edit', $agenda) }}" class="block truncate text-sm font-semibold text-slate-800 hover:text-primary">{{ $agenda->title }}</a>
                            <p class="text-xs text-slate-500">{{ $agenda->start_at->translatedFormat('d M Y, H.i') }}</p>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada agenda.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
