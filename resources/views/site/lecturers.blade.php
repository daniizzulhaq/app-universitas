@extends('layouts.app')

@section('title', 'Dosen')
@section('description', 'Daftar dosen tetap '.$site->get('site_name').'.')

@section('content')
    <x-page-header title="Dosen" subtitle="Pengajar berpengalaman yang membimbing mahasiswa meraih kompetensi terbaik." :breadcrumbs="['Akademik' => null, 'Dosen' => null]" />

    <x-section-layout section="akademik" active="route:lecturers.index">
        <form method="GET" class="mb-8 flex flex-col gap-3 sm:flex-row">
            <label class="sr-only" for="q">Cari dosen</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau bidang keahlian…" class="form-control flex-1 rounded-full px-5 py-2.5">
            <label class="sr-only" for="prodi">Program studi</label>
            <select id="prodi" name="prodi" class="form-control rounded-full px-5 py-2.5 sm:w-60" onchange="this.form.submit()">
                <option value="">Semua program studi</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->slug }}" @selected(request('prodi') === $program->slug)>{{ $program->fullName() }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Cari</button>
        </form>

        @if ($lecturers->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($lecturers as $lecturer)
                    @include('site.lecturers._card')
                @endforeach
            </div>
            {{ $lecturers->links() }}
        @else
            <x-empty-state icon="users" title="Data dosen tidak ditemukan" />
        @endif
    </x-section-layout>
@endsection
