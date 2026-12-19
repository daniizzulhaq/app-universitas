@extends('layouts.app')

@section('title', 'Unduh Dokumen')

@section('content')
    <x-page-header title="Unduh Dokumen" subtitle="Formulir, panduan, dan dokumen resmi yang dapat diunduh." :breadcrumbs="['Informasi' => null, 'Download' => null]" />

    <x-section-layout section="informasi" active="route:downloads.index">
        <form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row" role="search">
            <label for="q" class="sr-only">Cari dokumen</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari dokumen…" class="form-control flex-1 rounded-full px-5 py-2.5">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <button class="btn btn-primary">Cari</button>
        </form>

        @if ($categories->isNotEmpty())
            <div class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('downloads.index') }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-primary text-on-primary' => ! request('kategori'), 'bg-slate-100 text-slate-600 hover:bg-slate-200' => request('kategori')])>Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('downloads.index', ['kategori' => $cat]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-primary text-on-primary' => request('kategori') === $cat, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => request('kategori') !== $cat])>{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        @if ($downloads->isNotEmpty())
            <div class="divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200">
                @foreach ($downloads as $download)
                    <div class="flex flex-col gap-4 bg-white p-5 sm:flex-row sm:items-center">
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-primary-50 text-[11px] font-bold text-primary">{{ $download->extension() ?: 'FILE' }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $download->title }}</p>
                            @if ($download->description)
                                <p class="mt-0.5 line-clamp-2 text-sm text-slate-500">{{ $download->description }}</p>
                            @endif
                            <p class="mt-1 flex flex-wrap gap-x-3 text-xs text-slate-400">
                                @if ($download->category)<span>{{ $download->category }}</span>@endif
                                <span>{{ $download->humanSize() }}</span>
                                <span>{{ number_format($download->download_count, 0, ',', '.') }}× diunduh</span>
                            </p>
                        </div>
                        <a href="{{ route('downloads.file', $download) }}" class="btn btn-outline shrink-0">@svg('heroicon-o-arrow-down-tray', 'size-4') Unduh</a>
                    </div>
                @endforeach
            </div>
            {{ $downloads->links() }}
        @else
            <x-empty-state icon="document-arrow-down" title="Belum ada dokumen" />
        @endif
    </x-section-layout>
@endsection
