@extends('layouts.app')

@section('title', 'Kalender Akademik'.($year ? ' '.$year : ''))

@section('content')
    <x-page-header title="Kalender Akademik" :subtitle="$year ? 'Tahun Akademik '.$year : null" :breadcrumbs="['Akademik' => null, 'Kalender Akademik' => null]" />

    <x-section-layout section="akademik" active="route:calendar.index">
        @if ($years->count() > 1)
            <div class="mb-8 flex flex-wrap gap-2" role="tablist" aria-label="Tahun akademik">
                @foreach ($years as $y)
                    <a href="{{ route('calendar.index', ['tahun' => $y]) }}" @class(['rounded-full px-4 py-2 text-sm font-semibold transition', 'bg-primary text-on-primary' => $y === $year, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => $y !== $year])>
                        {{ $y }}
                    </a>
                @endforeach
            </div>
        @endif

        @forelse ($events as $semester => $items)
            <section class="mb-12">
                <h2 class="mb-5 flex items-center gap-3 font-display text-2xl font-semibold text-slate-900">
                    <span class="h-6 w-1.5 rounded-full bg-accent"></span> Semester {{ $semester }}
                </h2>
                <ol class="relative space-y-3 border-l-2 border-primary-100 pl-6">
                    @foreach ($items as $event)
                        <li class="relative">
                            <span @class(['absolute top-5 -left-[33px] size-4 rounded-full border-4 border-white', 'bg-accent ring-4 ring-accent-100' => $event->isOngoing(), 'bg-primary-300' => ! $event->isOngoing()])></span>
                            <div @class(['card flex flex-col gap-1 p-4 sm:flex-row sm:items-center sm:justify-between', '!border-accent bg-accent-50' => $event->isOngoing()])>
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $event->title }}</p>
                                    @if ($event->description)
                                        <p class="text-sm text-slate-500">{{ $event->description }}</p>
                                    @endif
                                </div>
                                <p class="flex shrink-0 items-center gap-1.5 text-sm font-medium text-primary">
                                    @svg('heroicon-o-calendar', 'size-4') {{ $event->dateRange() }}
                                    @if ($event->isOngoing())
                                        <span class="chip ml-1 bg-accent text-on-accent">Berlangsung</span>
                                    @endif
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @empty
            <x-empty-state icon="calendar-days" title="Kalender akademik belum tersedia" />
        @endforelse
    </x-section-layout>
@endsection
