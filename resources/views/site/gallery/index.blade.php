@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <x-page-header title="Galeri" subtitle="Dokumentasi kegiatan dan momen berharga di kampus." :breadcrumbs="['Informasi' => null, 'Galeri' => null]" />

    <div class="container-site py-12 lg:py-16">
        @if ($albums->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <a href="{{ route('gallery.show', $album) }}" class="group relative isolate block aspect-[4/3] overflow-hidden rounded-3xl bg-slate-200">
                        <x-cover :src="$album->cover?->url()" :alt="$album->title" class="absolute inset-0 -z-10 size-full transition duration-700 group-hover:scale-105" />
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                        <span class="chip absolute top-4 right-4 bg-white/90 text-slate-800">@svg('heroicon-o-photo', 'size-3.5') {{ $album->photos_count }}</span>
                        <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                            @if ($album->event_date)
                                <p class="text-xs text-white/70">{{ $album->event_date->translatedFormat('d F Y') }}</p>
                            @endif
                            <h2 class="mt-1 font-display text-xl font-semibold">{{ $album->title }}</h2>
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $albums->links() }}
        @else
            <x-empty-state icon="photo" title="Galeri masih kosong" />
        @endif
    </div>
@endsection
