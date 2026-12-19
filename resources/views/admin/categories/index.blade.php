@extends('layouts.admin')

@section('title', 'Kategori Berita')

@section('content')
    <x-admin.page-header title="Kategori Berita" :back="route('admin.posts.index')" />

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="admin-card overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Nama</th><th>Slug</th><th>Berita</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr x-data="{ editing: false }">
                            <td>
                                <span x-show="! editing" class="font-semibold text-slate-900">{{ $category->name }}</span>
                                <form x-cloak x-show="editing" method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input name="name" value="{{ $category->name }}" class="form-control" aria-label="Nama kategori">
                                    <button class="btn btn-primary rounded-lg py-1.5">Simpan</button>
                                </form>
                            </td>
                            <td><code class="text-xs text-slate-500">{{ $category->slug }}</code></td>
                            <td>{{ $category->posts_count }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" @click="editing = ! editing" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-primary-50 hover:text-primary" title="Ubah">@svg('heroicon-o-pencil-square', 'size-4')</button>
                                    <x-admin.row-actions :delete="route('admin.categories.destroy', $category)" confirm="Hapus kategori ini? Berita di dalamnya tidak ikut terhapus." />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-slate-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-card space-y-4 self-start p-5">
            @csrf
            <p class="font-semibold text-slate-900">Tambah kategori</p>
            <x-admin.field name="name" label="Nama kategori" required />
            <button class="btn btn-primary w-full rounded-lg">Tambah</button>
        </form>
    </div>
@endsection
