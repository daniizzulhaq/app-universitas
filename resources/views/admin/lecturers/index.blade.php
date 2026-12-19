@extends('layouts.admin')

@section('title', 'Dosen')

@section('content')
    <x-admin.page-header title="Dosen" subtitle="Jumlah dosen aktif otomatis tampil di beranda.">
        <x-slot:actions>
            <a href="{{ route('admin.lecturers.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tambah dosen</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4">
            <x-admin.search placeholder="Cari nama atau NIDN…">
                <select name="program" class="form-control w-auto" aria-label="Program studi">
                    <option value="">Semua prodi</option>
                    @foreach ($programs as $id => $name)
                        <option value="{{ $id }}" @selected((string) request('program') === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </x-admin.search>
        </div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Nama</th><th>NIDN</th><th>Program Studi</th><th>Jabatan</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($lecturers as $lecturer)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-cover :src="$lecturer->photoUrl()" alt="" icon="user" class="size-10 shrink-0 rounded-full [&_svg]:size-5" />
                                    <span class="font-semibold text-slate-900">{{ $lecturer->name }}</span>
                                </div>
                            </td>
                            <td>{{ $lecturer->nidn ?: '—' }}</td>
                            <td>{{ $lecturer->studyProgram?->fullName() ?? '—' }}</td>
                            <td>{{ $lecturer->functional_position ?: '—' }}</td>
                            <td><x-admin.status :active="$lecturer->is_active" on="Aktif" off="Nonaktif" /></td>
                            <td><x-admin.row-actions :edit="route('admin.lecturers.edit', $lecturer)" :delete="route('admin.lecturers.destroy', $lecturer)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada data dosen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $lecturers->links() }}
@endsection
