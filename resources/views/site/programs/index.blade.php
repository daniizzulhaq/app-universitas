@extends('layouts.app')

@section('title', 'Program Studi')
@section('description', 'Daftar program studi beserta jenjang dan status akreditasi di '.$site->get('site_name').'.')

@section('content')
    <x-page-header title="Program Studi" subtitle="Temukan program studi yang tepat untuk masa depan Anda." :breadcrumbs="['Akademik' => null, 'Program Studi' => null]" />

    <x-section-layout section="akademik" active="route:programs.index">
        @if ($programs->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($programs as $program)
                    @include('site.programs._card')
                @endforeach
            </div>

            <div class="mt-12 overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <caption class="bg-slate-50 px-5 py-4 text-left font-display text-lg font-semibold text-slate-900">Ringkasan Akreditasi Program Studi</caption>
                    <thead class="border-y border-slate-200 bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Program Studi</th>
                            <th scope="col" class="px-5 py-3">Jenjang</th>
                            <th scope="col" class="px-5 py-3">Akreditasi</th>
                            <th scope="col" class="px-5 py-3">Dosen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($programs as $program)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-900"><a href="{{ route('programs.show', $program) }}" class="hover:text-primary">{{ $program->name }}</a></td>
                                <td class="px-5 py-3">{{ $program->degree }}</td>
                                <td class="px-5 py-3"><span class="chip bg-accent-100 text-accent-700">{{ $program->accreditation ?: '—' }}</span></td>
                                <td class="px-5 py-3">{{ $program->lecturers_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state icon="academic-cap" title="Program studi belum ditambahkan" />
        @endif
    </x-section-layout>
@endsection
