@extends('layouts.admin')

@section('title', 'Kalender Akademik')

@section('content')
    <x-admin.page-header title="Kalender Akademik">
        <x-slot:actions>
            <a href="{{ route('admin.calendars.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tambah kegiatan</a>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($years->isNotEmpty())
        <div class="mb-5 flex flex-wrap gap-2">
            @foreach ($years as $y)
                <a href="{{ route('admin.calendars.index', ['year' => $y]) }}" @class(['rounded-lg px-3 py-1.5 text-sm font-semibold', 'bg-primary text-on-primary' => $y === $year, 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' => $y !== $year])>{{ $y }}</a>
            @endforeach
        </div>
    @endif

    <div class="admin-card overflow-x-auto">
        <table class="table-admin">
            <thead><tr><th>Kegiatan</th><th>Semester</th><th>Tanggal</th><th class="sr-only">Aksi</th></tr></thead>
            <tbody>
                @forelse ($calendars as $event)
                    <tr>
                        <td>
                            <p class="font-semibold text-slate-900">{{ $event->title }}</p>
                            @if ($event->description)<p class="text-xs text-slate-500">{{ $event->description }}</p>@endif
                        </td>
                        <td>{{ $event->semester ?: '—' }}</td>
                        <td class="whitespace-nowrap">{{ $event->dateRange() }}</td>
                        <td><x-admin.row-actions :edit="route('admin.calendars.edit', $event)" :delete="route('admin.calendars.destroy', $event)" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-slate-500">Belum ada kegiatan kalender.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
