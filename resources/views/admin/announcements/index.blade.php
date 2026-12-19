@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <x-admin.page-header title="Pengumuman">
        <x-slot:actions>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Pengumuman baru</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4"><x-admin.search placeholder="Cari pengumuman…" /></div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Judul</th><th>Terbit</th><th>Berlaku s.d.</th><th>Status</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($announcements as $item)
                        @php($expired = $item->expires_at && $item->expires_at->lt(today()))
                        <tr>
                            <td>
                                <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                                <div class="mt-1 flex gap-1">
                                    @if ($item->is_important)<span class="chip bg-red-50 text-red-700">Penting</span>@endif
                                    @if ($item->attachment)<span class="chip bg-slate-100 text-slate-600">@svg('heroicon-o-paper-clip', 'size-3') Lampiran</span>@endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap">{{ $item->published_at?->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap">{{ $item->expires_at?->translatedFormat('d M Y') ?? 'Tanpa batas' }}</td>
                            <td><x-admin.status :active="$item->is_published && ! $expired" :off="$expired ? 'Kedaluwarsa' : 'Draf'" on="Aktif" /></td>
                            <td><x-admin.row-actions :view="route('announcements.show', $item)" :edit="route('admin.announcements.edit', $item)" :delete="route('admin.announcements.destroy', $item)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $announcements->links() }}
@endsection
