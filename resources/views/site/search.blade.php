@extends('layouts.app')

@section('title', $term ? 'Hasil pencarian: '.$term : 'Pencarian')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <x-page-header title="Pencarian" :breadcrumbs="['Pencarian' => null]">
        <form action="{{ route('search') }}" method="GET" class="mt-8 flex max-w-2xl gap-2 rounded-full bg-white p-1.5" role="search">
            <label for="search-q" class="sr-only">Kata kunci</label>
            <input id="search-q" type="search" name="q" value="{{ $term }}" minlength="3" required placeholder="Ketik minimal 3 huruf…" class="w-full rounded-full border-0 px-5 text-slate-800 focus:ring-0">
            <button class="btn btn-accent shrink-0">Cari</button>
        </form>
    </x-page-header>

    <div class="container-site max-w-4xl py-12 lg:py-16">
        @if (mb_strlen($term) < 3)
            <x-empty-state icon="magnifying-glass" title="Masukkan kata kunci" message="Ketik minimal 3 huruf untuk mencari berita, pengumuman, halaman, program studi, atau dokumen." />
        @elseif ($results->isEmpty())
            <x-empty-state icon="magnifying-glass" title="Tidak ada hasil" message="Tidak ditemukan hasil untuk &quot;{{ $term }}&quot;. Coba kata kunci lain." />
        @else
            <p class="mb-6 text-sm text-slate-500">{{ $results->count() }} hasil untuk <strong class="text-slate-900">"{{ $term }}"</strong></p>
            <ul class="space-y-3">
                @foreach ($results as $result)
                    <li>
                        <a href="{{ $result['url'] }}" class="card group block p-5 transition hover:border-primary-200">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="chip bg-primary-50 text-primary-700">{{ $result['type'] }}</span>
                                @if ($result['date'])
                                    <span class="text-slate-400">{{ $result['date']->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            <p class="mt-2 font-semibold text-slate-900 group-hover:text-primary">{{ $result['title'] }}</p>
                            @if ($result['summary'])
                                <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $result['summary'] }}</p>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
