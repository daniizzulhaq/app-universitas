@extends('layouts.admin')

@section('title', 'Halaman')

@section('content')
    <x-admin.page-header title="Halaman Statis" subtitle="Isi halaman Profil, Akademik, Tri Dharma, Kemahasiswaan, dan PMB.">
        <x-slot:actions>
            <a href="{{ route('admin.pages.create', ['section' => request('section')]) }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Halaman baru</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4">
            <x-admin.search placeholder="Cari judul halaman…">
                <select name="section" class="form-control w-auto" aria-label="Grup menu">
                    <option value="">Semua grup</option>
                    @foreach ($sections as $key => $label)
                        <option value="{{ $key }}" @selected(request('section') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.search>
        </div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Judul</th><th>Grup / URL</th><th>Status</th><th>Diperbarui</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td class="font-semibold text-slate-900">{{ $page->title }}</td>
                            <td><span class="chip bg-primary-50 text-primary-700">{{ $sections[$page->section] ?? $page->section }}</span> <code class="ml-1 text-xs text-slate-500">/{{ $page->section }}/{{ $page->slug }}</code></td>
                            <td><x-admin.status :active="$page->is_published" /></td>
                            <td class="whitespace-nowrap text-slate-500">{{ $page->updated_at->diffForHumans() }}</td>
                            <td>
                                <x-admin.row-actions :view="$page->section !== 'pmb' ? $page->url() : route('pmb')" :edit="route('admin.pages.edit', $page)"
                                                     :delete="auth()->user()->can('delete', $page) ? route('admin.pages.destroy', $page) : null" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada halaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $pages->links() }}
@endsection
