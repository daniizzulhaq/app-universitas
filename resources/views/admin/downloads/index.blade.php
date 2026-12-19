@extends('layouts.admin')

@section('title', 'Download')

@section('content')
    <x-admin.page-header title="Dokumen Unduhan">
        <x-slot:actions>
            <a href="{{ route('admin.downloads.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-arrow-up-tray', 'size-4') Unggah dokumen</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4"><x-admin.search placeholder="Cari dokumen…" /></div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Dokumen</th><th>Kategori</th><th>Ukuran</th><th>Diunduh</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($downloads as $download)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-primary-50 text-[10px] font-bold text-primary">{{ $download->extension() }}</span>
                                    <span class="font-semibold text-slate-900">{{ $download->title }}</span>
                                </div>
                            </td>
                            <td>{{ $download->category ?: '—' }}</td>
                            <td class="whitespace-nowrap">{{ $download->humanSize() }}</td>
                            <td>{{ $download->download_count }}</td>
                            <td><x-admin.status :active="$download->is_published" /></td>
                            <td><x-admin.row-actions :view="route('downloads.file', $download)" :edit="route('admin.downloads.edit', $download)" :delete="route('admin.downloads.destroy', $download)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada dokumen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $downloads->links() }}
@endsection
