@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
    <x-page-header title="Agenda Kegiatan" subtitle="Jadwal kegiatan akademik dan non-akademik kampus." :breadcrumbs="['Informasi' => null, 'Agenda' => null]" />

    <x-section-layout section="informasi" active="route:agendas.index">
        <div class="mb-8 inline-flex rounded-full bg-slate-100 p-1">
            <a href="{{ route('agendas.index') }}" @class(['rounded-full px-5 py-2 text-sm font-semibold transition', 'bg-white text-primary shadow-sm' => ! $past, 'text-slate-600' => $past])>Mendatang</a>
            <a href="{{ route('agendas.index', ['tampil' => 'lalu']) }}" @class(['rounded-full px-5 py-2 text-sm font-semibold transition', 'bg-white text-primary shadow-sm' => $past, 'text-slate-600' => ! $past])>Telah berlalu</a>
        </div>

        @if ($agendas->isNotEmpty())
            <div class="space-y-4">
                @foreach ($agendas as $agenda)
                    <a href="{{ route('agendas.show', $agenda) }}" class="card group grid overflow-hidden transition hover:border-primary-200 hover:shadow-lg hover:shadow-primary/5 sm:grid-cols-[180px_1fr]">
                        <div class="flex items-center justify-center gap-3 bg-primary p-5 text-on-primary sm:flex-col sm:gap-0">
                            <span class="font-display text-5xl leading-none font-semibold">{{ $agenda->start_at->format('d') }}</span>
                            <span class="text-sm font-semibold uppercase opacity-80 sm:mt-1">{{ $agenda->start_at->translatedFormat('F Y') }}</span>
                        </div>
                        <div class="p-5">
                            <h2 class="font-display text-xl font-semibold text-slate-900 group-hover:text-primary">{{ $agenda->title }}</h2>
                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5 text-sm text-slate-500">
                                <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-clock', 'size-4 text-accent') {{ $agenda->start_at->translatedFormat('l, H.i') }} WIB</span>
                                @if ($agenda->location)
                                    <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-map-pin', 'size-4 text-accent') {{ $agenda->location }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $agendas->links() }}
        @else
            <x-empty-state icon="calendar-days" :title="$past ? 'Belum ada agenda yang telah berlalu' : 'Belum ada agenda mendatang'" />
        @endif
    </x-section-layout>
@endsection
