@extends('layouts.admin')

@section('title', 'Prestasi')

@section('content')
    <x-admin.page-header title="Prestasi Mahasiswa">
        <x-slot:actions>
            <a href="{{ route('admin.achievements.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tambah prestasi</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4"><x-admin.search placeholder="Cari prestasi atau nama mahasiswa…" /></div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Prestasi</th><th>Mahasiswa</th><th>Tingkat</th><th>Tanggal</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($achievements as $achievement)
                        <tr>
                            <td>
                                <p class="font-semibold text-slate-900">{{ $achievement->title }}</p>
                                <p class="text-xs text-slate-500">{{ $achievement->rank }}</p>
                            </td>
                            <td>
                                {{ $achievement->student_name }}
                                <p class="text-xs text-slate-500">{{ $achievement->studyProgram?->fullName() }}</p>
                            </td>
                            <td>{{ $achievement->level ?: '—' }}</td>
                            <td class="whitespace-nowrap">{{ $achievement->achieved_at?->translatedFormat('d M Y') ?? '—' }}</td>
                            <td><x-admin.status :active="$achievement->is_published" /></td>
                            <td><x-admin.row-actions :view="route('achievements.show', $achievement)" :edit="route('admin.achievements.edit', $achievement)" :delete="route('admin.achievements.destroy', $achievement)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada data prestasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $achievements->links() }}
@endsection
