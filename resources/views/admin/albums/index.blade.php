@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <x-admin.page-header title="Galeri" subtitle="Foto dikelompokkan per album kegiatan.">
        <x-slot:actions>
            <a href="{{ route('admin.albums.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Album baru</a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.search placeholder="Cari album…" class="mb-5" />

    @if ($albums->isNotEmpty())
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($albums as $album)
                <div class="admin-card overflow-hidden">
                    <a href="{{ route('admin.albums.edit', $album) }}" class="block">
                        <x-cover :src="$album->cover?->url()" :alt="$album->title" class="aspect-[4/3] w-full" />
                    </a>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('admin.albums.edit', $album) }}" class="font-semibold text-slate-900 hover:text-primary">{{ $album->title }}</a>
                            <x-admin.status :active="$album->is_published" />
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $album->photos_count }} foto · {{ $album->event_date?->translatedFormat('d M Y') ?? '—' }}</p>
                        <div class="mt-3 border-t border-slate-100 pt-2">
                            <x-admin.row-actions :view="route('gallery.show', $album)" :edit="route('admin.albums.edit', $album)" :delete="route('admin.albums.destroy', $album)" confirm="Hapus album beserta seluruh fotonya?" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $albums->links() }}
    @else
        <x-empty-state icon="photo" title="Belum ada album" />
    @endif
@endsection
