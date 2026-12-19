@extends('layouts.admin')

@section('title', 'Pimpinan')

@section('content')
    <x-admin.page-header title="Pimpinan" subtitle="Urutan pertama ditampilkan paling menonjol (mis. Rektor).">
        <x-slot:actions>
            <a href="{{ route('admin.leaders.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tambah pimpinan</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card overflow-x-auto">
        <table class="table-admin">
            <thead><tr><th>#</th><th>Nama</th><th>Jabatan</th><th>Periode</th><th class="sr-only">Aksi</th></tr></thead>
            <tbody>
                @forelse ($leaders as $leader)
                    <tr>
                        <td class="text-slate-400">{{ $leader->sort_order }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-cover :src="$leader->photoUrl()" alt="" icon="user" class="size-10 shrink-0 rounded-full [&_svg]:size-5" />
                                <span class="font-semibold text-slate-900">{{ $leader->name }}</span>
                            </div>
                        </td>
                        <td>{{ $leader->position }}</td>
                        <td>{{ $leader->period ?: '—' }}</td>
                        <td><x-admin.row-actions :edit="route('admin.leaders.edit', $leader)" :delete="route('admin.leaders.destroy', $leader)" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada data pimpinan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
