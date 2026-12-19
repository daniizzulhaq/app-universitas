@extends('layouts.admin')

@section('title', 'Agenda')

@section('content')
    <x-admin.page-header title="Agenda">
        <x-slot:actions>
            <a href="{{ route('admin.agendas.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Agenda baru</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4"><x-admin.search placeholder="Cari agenda…" /></div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Agenda</th><th>Waktu</th><th>Lokasi</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($agendas as $agenda)
                        @php($past = ($agenda->end_at ?? $agenda->start_at)->isPast())
                        <tr @class(['opacity-60' => $past])>
                            <td class="font-semibold text-slate-900">{{ $agenda->title }}</td>
                            <td class="whitespace-nowrap">{{ $agenda->start_at->translatedFormat('d M Y, H.i') }}</td>
                            <td>{{ $agenda->location ?: '—' }}</td>
                            <td><x-admin.status :active="$agenda->is_published && ! $past" :off="$past ? 'Selesai' : 'Draf'" on="Mendatang" /></td>
                            <td><x-admin.row-actions :view="route('agendas.show', $agenda)" :edit="route('admin.agendas.edit', $agenda)" :delete="route('admin.agendas.destroy', $agenda)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada agenda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $agendas->links() }}
@endsection
