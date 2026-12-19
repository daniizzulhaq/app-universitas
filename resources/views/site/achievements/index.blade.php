@extends('layouts.app')

@section('title', 'Prestasi Mahasiswa')

@section('content')
    <x-page-header title="Prestasi Mahasiswa" subtitle="Capaian membanggakan mahasiswa di berbagai tingkat kompetisi." :breadcrumbs="['Kemahasiswaan' => null, 'Prestasi' => null]" />

    <x-section-layout section="kemahasiswaan" active="route:achievements.index">
        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('achievements.index') }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-primary text-on-primary' => ! $level, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => $level])>Semua tingkat</a>
            @foreach ($levels as $item)
                <a href="{{ route('achievements.index', ['tingkat' => $item]) }}" @class(['rounded-full px-4 py-1.5 text-sm font-semibold', 'bg-primary text-on-primary' => $level === $item, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => $level !== $item])>{{ $item }}</a>
            @endforeach
        </div>

        @if ($achievements->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($achievements as $achievement)
                    @include('site.achievements._card')
                @endforeach
            </div>
            {{ $achievements->links() }}
        @else
            <x-empty-state icon="trophy" title="Belum ada data prestasi" />
        @endif
    </x-section-layout>
@endsection
