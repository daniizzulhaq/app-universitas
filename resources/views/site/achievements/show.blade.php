@extends('layouts.app')

@section('title', $achievement->title)
@section('description', $achievement->student_name.' — '.$achievement->title)
@if ($achievement->imageUrl())
    @section('og_image', $achievement->imageUrl())
@endif

@section('content')
    <x-page-header :title="$achievement->title" :breadcrumbs="['Kemahasiswaan' => null, 'Prestasi' => route('achievements.index'), \Illuminate\Support\Str::limit($achievement->title, 40) => null]" />

    <x-section-layout section="kemahasiswaan" active="route:achievements.index">
        <dl class="mb-10 grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['Mahasiswa', $achievement->student_name, 'user'],
                ['Program Studi', $achievement->studyProgram?->fullName(), 'academic-cap'],
                ['Tingkat', $achievement->level, 'globe-asia-australia'],
                ['Peringkat', $achievement->rank, 'trophy'],
                ['Penyelenggara', $achievement->organizer, 'building-office'],
                ['Waktu', $achievement->achieved_at?->translatedFormat('d F Y'), 'calendar'],
            ] as [$label, $value, $icon])
                @if ($value)
                    <div class="card p-4">
                        <dt class="flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">@svg('heroicon-o-'.$icon, 'size-4 text-accent') {{ $label }}</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-slate-900">{{ $value }}</dd>
                    </div>
                @endif
            @endforeach
        </dl>

        @if ($achievement->imageUrl())
            <img src="{{ $achievement->imageUrl() }}" alt="{{ $achievement->title }}" class="mb-10 w-full rounded-3xl object-cover">
        @endif

        @if (filled($achievement->description))
            <x-prose>{!! $achievement->description !!}</x-prose>
        @endif

        @if ($others->isNotEmpty())
            <h2 class="mt-14 mb-6 font-display text-2xl font-semibold text-slate-900">Prestasi Lainnya</h2>
            <div class="grid gap-5 sm:grid-cols-3">
                @foreach ($others as $achievement)
                    @include('site.achievements._card')
                @endforeach
            </div>
        @endif
    </x-section-layout>
@endsection
