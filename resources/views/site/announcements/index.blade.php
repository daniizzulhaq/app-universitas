@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <x-page-header title="Pengumuman" subtitle="Informasi resmi untuk mahasiswa, dosen, dan masyarakat." :breadcrumbs="['Informasi' => null, 'Pengumuman' => null]" />

    <x-section-layout section="informasi" active="route:announcements.index">
        <form method="GET" class="mb-8 flex gap-2" role="search">
            <label for="q" class="sr-only">Cari pengumuman</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari pengumuman…" class="form-control rounded-full px-5">
            <button class="btn btn-primary">Cari</button>
        </form>

        @if ($announcements->isNotEmpty())
            <div class="space-y-3">
                @foreach ($announcements as $item)
                    @php($expired = $item->expires_at && $item->expires_at->lt(today()))
                    <a href="{{ route('announcements.show', $item) }}" @class(['card group flex gap-4 p-4 transition hover:border-primary-200 hover:shadow-lg hover:shadow-primary/5 sm:p-5', 'opacity-70' => $expired])>
                        <x-date-badge :date="$item->published_at ?? $item->created_at" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap gap-1.5">
                                @if ($item->is_important)
                                    <span class="chip bg-red-50 text-red-700">Penting</span>
                                @endif
                                @if ($item->attachment)
                                    <span class="chip bg-slate-100 text-slate-600">@svg('heroicon-o-paper-clip', 'size-3') Lampiran</span>
                                @endif
                                @if ($expired)
                                    <span class="chip bg-slate-100 text-slate-500">Sudah berakhir</span>
                                @endif
                            </div>
                            <h2 class="mt-1 font-semibold text-slate-900 group-hover:text-primary">{{ $item->title }}</h2>
                            <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $item->summary(180) }}</p>
                        </div>
                        @svg('heroicon-m-chevron-right', 'hidden size-5 shrink-0 self-center text-slate-300 transition group-hover:translate-x-1 group-hover:text-primary sm:block')
                    </a>
                @endforeach
            </div>
            {{ $announcements->links() }}
        @else
            <x-empty-state icon="megaphone" title="Belum ada pengumuman aktif" />
        @endif
    </x-section-layout>
@endsection
