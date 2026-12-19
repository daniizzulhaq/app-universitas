@extends('layouts.app')

@section('title', $program->fullName())
@section('description', (string) $program->excerpt)
@if ($program->imageUrl())
    @section('og_image', $program->imageUrl())
@endif

@section('content')
    <x-page-header :title="$program->name" :subtitle="$program->excerpt" :image="$program->imageUrl()"
                   :breadcrumbs="['Akademik' => null, 'Program Studi' => route('programs.index'), $program->name => null]">
        <div class="mt-8 flex flex-wrap gap-3">
            <span class="chip bg-white/10 px-4 py-2 text-sm text-white ring-1 ring-white/20">@svg('heroicon-o-academic-cap', 'size-4') {{ $program->degree }} · {{ \App\Models\StudyProgram::DEGREES[$program->degree] ?? '' }}</span>
            @if ($program->accreditation)
                <span class="chip bg-accent px-4 py-2 text-sm text-on-accent">@svg('heroicon-s-check-badge', 'size-4') Akreditasi {{ $program->accreditation }}</span>
            @endif
        </div>
    </x-page-header>

    <x-section-layout section="akademik" active="route:programs.index">
        <dl class="mb-10 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['Ketua Program Studi', $program->head_name ?: '—', 'user'],
                ['Kode Prodi', $program->code ?: '—', 'hashtag'],
                ['SK Akreditasi', $program->accreditation_sk ?: '—', 'document-check'],
            ] as [$label, $value, $icon])
                <div class="card p-4">
                    <dt class="flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">@svg('heroicon-o-'.$icon, 'size-4 text-accent') {{ $label }}</dt>
                    <dd class="mt-1.5 text-sm font-semibold break-words text-slate-900">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if (filled($program->description))
            <x-prose>{!! $program->description !!}</x-prose>
        @endif

        @if (filled($program->vision_mission))
            <div class="mt-12 rounded-3xl bg-primary-50 p-6 sm:p-10">
                <h2 class="mb-4 font-display text-2xl font-semibold text-primary-900">Visi & Misi</h2>
                <x-prose>{!! $program->vision_mission !!}</x-prose>
            </div>
        @endif

        @if (blank($program->description) && blank($program->vision_mission))
            <x-empty-state icon="document-text" title="Profil program studi sedang disiapkan" />
        @endif

        @if ($program->lecturers->isNotEmpty())
            <h2 class="mt-14 mb-6 font-display text-2xl font-semibold text-slate-900">Dosen Program Studi</h2>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($program->lecturers as $lecturer)
                    @include('site.lecturers._card')
                @endforeach
            </div>
        @endif

        @if ($program->achievements->isNotEmpty())
            <h2 class="mt-14 mb-6 font-display text-2xl font-semibold text-slate-900">Prestasi Mahasiswa</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($program->achievements as $achievement)
                    @include('site.achievements._card')
                @endforeach
            </div>
        @endif

        <x-slot:aside>
            @if ($others->isNotEmpty())
                <div class="card p-5">
                    <p class="mb-3 font-display text-lg font-semibold text-slate-900">Program Studi Lain</p>
                    <ul class="space-y-1">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ route('programs.show', $other) }}" class="flex items-center justify-between rounded-lg px-2 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary">
                                    {{ $other->fullName() }}
                                    <span class="chip bg-slate-100 text-slate-600">{{ $other->accreditation ?: '—' }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-slot:aside>
    </x-section-layout>
@endsection
