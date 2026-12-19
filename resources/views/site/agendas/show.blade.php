@extends('layouts.app')

@section('title', $agenda->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $agenda->description), 170))

@section('content')
    <x-page-header :title="$agenda->title" :breadcrumbs="['Informasi' => null, 'Agenda' => route('agendas.index'), \Illuminate\Support\Str::limit($agenda->title, 40) => null]" />

    <x-section-layout section="informasi" active="route:agendas.index">
        <dl class="mb-10 grid gap-4 sm:grid-cols-3">
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">@svg('heroicon-o-calendar', 'size-4 text-accent') Tanggal</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">
                    {{ $agenda->start_at->translatedFormat('l, d F Y') }}
                    @if ($agenda->end_at && ! $agenda->end_at->isSameDay($agenda->start_at))
                        – {{ $agenda->end_at->translatedFormat('d F Y') }}
                    @endif
                </dd>
            </div>
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">@svg('heroicon-o-clock', 'size-4 text-accent') Waktu</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $agenda->start_at->format('H.i') }}{{ $agenda->end_at ? ' – '.$agenda->end_at->format('H.i') : '' }} WIB</dd>
            </div>
            <div class="card p-4">
                <dt class="flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">@svg('heroicon-o-map-pin', 'size-4 text-accent') Lokasi</dt>
                <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $agenda->location ?: '—' }}</dd>
            </div>
        </dl>

        @if ($agenda->imageUrl())
            <img src="{{ $agenda->imageUrl() }}" alt="{{ $agenda->title }}" class="mb-10 w-full rounded-3xl object-cover">
        @endif

        @if (filled($agenda->description))
            <x-prose>{!! $agenda->description !!}</x-prose>
        @endif

        <x-slot:aside>
            @if ($upcoming->isNotEmpty())
                <div class="card p-5">
                    <p class="mb-3 font-display text-lg font-semibold text-slate-900">Agenda Lainnya</p>
                    <ul class="space-y-3">
                        @foreach ($upcoming as $other)
                            <li>
                                <a href="{{ route('agendas.show', $other) }}" class="group flex gap-3">
                                    <x-date-badge :date="$other->start_at" class="scale-90" />
                                    <span class="text-sm font-medium text-slate-700 group-hover:text-primary">{{ $other->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-slot:aside>
    </x-section-layout>
@endsection
