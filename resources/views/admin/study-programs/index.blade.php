@extends('layouts.admin')

@section('title', 'Program Studi')

@section('content')
    <x-admin.page-header title="Program Studi" subtitle="Jumlah prodi aktif otomatis tampil di beranda.">
        <x-slot:actions>
            <a href="{{ route('admin.study-programs.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tambah prodi</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card overflow-x-auto">
        <table class="table-admin">
            <thead><tr><th>#</th><th>Program Studi</th><th>Akreditasi</th><th>Ketua Prodi</th><th>Dosen</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr>
                        <td class="text-slate-400">{{ $program->sort_order }}</td>
                        <td><span class="chip mr-1 bg-primary text-on-primary">{{ $program->degree }}</span> <span class="font-semibold text-slate-900">{{ $program->name }}</span></td>
                        <td>{{ $program->accreditation ?: '—' }}</td>
                        <td>{{ $program->head_name ?: '—' }}</td>
                        <td>{{ $program->lecturers_count }}</td>
                        <td><x-admin.status :active="$program->is_active" on="Aktif" off="Nonaktif" /></td>
                        <td><x-admin.row-actions :view="route('programs.show', $program)" :edit="route('admin.study-programs.edit', $program)" :delete="route('admin.study-programs.destroy', $program)" confirm="Hapus program studi? Dosen & prestasi terkait akan dilepas dari prodi ini." /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-slate-500">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
