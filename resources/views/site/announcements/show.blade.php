@extends('layouts.app')

@section('title', $announcement->title)
@section('description', $announcement->summary(170))

@section('content')
    <x-page-header :title="$announcement->title" :breadcrumbs="['Informasi' => null, 'Pengumuman' => route('announcements.index'), \Illuminate\Support\Str::limit($announcement->title, 40) => null]">
        <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-white/75">
            <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-calendar', 'size-4') Diterbitkan {{ ($announcement->published_at ?? $announcement->created_at)->translatedFormat('d F Y') }}</span>
            @if ($announcement->expires_at)
                <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-clock', 'size-4') Berlaku s.d. {{ $announcement->expires_at->translatedFormat('d F Y') }}</span>
            @endif
            @if ($announcement->is_important)
                <span class="chip bg-red-500 text-white">Penting</span>
            @endif
        </div>
    </x-page-header>

    <x-section-layout section="informasi" active="route:announcements.index">
        <x-prose>{!! $announcement->content !!}</x-prose>

        @if ($announcement->attachmentUrl())
            <a href="{{ $announcement->attachmentUrl() }}" target="_blank" rel="noopener" class="card mt-10 flex items-center gap-4 p-5 transition hover:border-primary-200">
                <span class="grid size-12 place-items-center rounded-xl bg-primary-50 text-primary">@svg('heroicon-o-document-arrow-down', 'size-6')</span>
                <span class="flex-1">
                    <span class="block font-semibold text-slate-900">Unduh lampiran</span>
                    <span class="block text-sm text-slate-500">{{ strtoupper(pathinfo($announcement->attachment, PATHINFO_EXTENSION)) }}</span>
                </span>
                @svg('heroicon-m-arrow-down-tray', 'size-5 text-primary')
            </a>
        @endif

        <x-slot:aside>
            @if ($others->isNotEmpty())
                <div class="card p-5">
                    <p class="mb-3 font-display text-lg font-semibold text-slate-900">Pengumuman Lainnya</p>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($others as $other)
                            <li><a href="{{ route('announcements.show', $other) }}" class="block py-3 text-sm font-medium text-slate-700 hover:text-primary">{{ $other->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-slot:aside>
    </x-section-layout>
@endsection
