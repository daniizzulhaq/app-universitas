@extends('layouts.app')

@section('title', $album->title)
@section('description', (string) $album->description)
@if ($album->photos->first())
    @section('og_image', $album->photos->first()->url())
@endif

@section('content')
    <x-page-header :title="$album->title" :subtitle="$album->description" :breadcrumbs="['Informasi' => null, 'Galeri' => route('gallery.index'), \Illuminate\Support\Str::limit($album->title, 40) => null]">
        <p class="mt-5 flex flex-wrap gap-4 text-sm text-white/70">
            @if ($album->event_date)
                <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-calendar', 'size-4') {{ $album->event_date->translatedFormat('d F Y') }}</span>
            @endif
            <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-photo', 'size-4') {{ $album->photos->count() }} foto</span>
        </p>
    </x-page-header>

    @php($captions = $album->photos->map(fn ($p) => $p->caption ?: $album->title)->values())
    <div class="container-site py-12 lg:py-16" x-data="lightbox(@js($album->photos->map->url()->values()), @js($captions))">
        @if ($album->photos->isNotEmpty())
            <div class="columns-2 gap-3 sm:columns-3 lg:columns-4">
                @foreach ($album->photos as $i => $photo)
                    <button type="button" @click="show({{ $i }})" class="group mb-3 block w-full break-inside-avoid overflow-hidden rounded-2xl" aria-label="Perbesar foto {{ $i + 1 }}">
                        <img src="{{ $photo->url() }}" alt="{{ $captions[$i] }}" loading="lazy" class="w-full transition duration-500 group-hover:scale-105">
                    </button>
                @endforeach
            </div>
        @else
            <x-empty-state icon="photo" title="Album ini belum berisi foto" />
        @endif
        @include('partials.lightbox')

        <a href="{{ route('gallery.index') }}" class="link-arrow mt-10">@svg('heroicon-m-arrow-left', 'size-4') Kembali ke galeri</a>
    </div>
@endsection
