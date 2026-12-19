@extends('layouts.app')

@section('title', 'Pimpinan')

@section('content')
    <x-page-header title="Pimpinan" :subtitle="'Jajaran pimpinan '.$site->get('site_name').'.'" :breadcrumbs="['Profil' => null, 'Pimpinan' => null]" />

    <x-section-layout section="profil" active="route:leaders.index">
        @if ($leaders->isNotEmpty())
            @php($head = $leaders->first())
            <div class="card mb-8 grid overflow-hidden sm:grid-cols-[240px_1fr]">
                <x-cover :src="$head->photoUrl()" :alt="$head->name" icon="user" class="aspect-[4/5] w-full sm:h-full" />
                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <p class="eyebrow">{{ $head->position }}</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-slate-900">{{ $head->name }}</h2>
                    @if ($head->period)
                        <p class="mt-1 text-sm text-slate-500">Periode {{ $head->period }}</p>
                    @endif
                    @if ($head->bio)
                        <p class="mt-4 leading-relaxed text-slate-600">{!! nl2br(e($head->bio)) !!}</p>
                    @endif
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($leaders->skip(1) as $leader)
                    <div class="card overflow-hidden">
                        <x-cover :src="$leader->photoUrl()" :alt="$leader->name" icon="user" class="aspect-[4/4] w-full" />
                        <div class="p-5">
                            <p class="text-xs font-bold tracking-wide text-accent-700 uppercase">{{ $leader->position }}</p>
                            <p class="mt-1 font-display text-lg font-semibold text-slate-900">{{ $leader->name }}</p>
                            @if ($leader->period)
                                <p class="mt-0.5 text-xs text-slate-500">Periode {{ $leader->period }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="user-group" title="Data pimpinan belum tersedia" />
        @endif
    </x-section-layout>
@endsection
