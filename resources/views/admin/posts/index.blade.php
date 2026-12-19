@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    <x-admin.page-header title="Berita" subtitle="Kelola berita dan artikel kampus.">
        <x-slot:actions>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline rounded-lg">@svg('heroicon-o-tag', 'size-4') Kategori</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary rounded-lg">@svg('heroicon-o-plus', 'size-4') Tulis berita</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-card">
        <div class="border-b border-slate-100 p-4">
            <x-admin.search placeholder="Cari judul berita…">
                <select name="category" class="form-control w-auto" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}" @selected((string) request('category') === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </x-admin.search>
        </div>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead><tr><th>Berita</th><th>Kategori</th><th>Status</th><th>Dibaca</th><th class="sr-only">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-cover :src="$post->imageUrl()" alt="" icon="newspaper" class="h-12 w-16 shrink-0 rounded-lg [&_svg]:size-5" />
                                    <div class="min-w-0">
                                        <p class="line-clamp-1 font-semibold text-slate-900">{{ $post->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $post->published_at?->translatedFormat('d M Y, H.i') }} · {{ $post->author?->name ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $post->category?->name ?? '—' }}</td>
                            <td><x-admin.status :active="$post->is_published && (! $post->published_at || $post->published_at->isPast())" :off="$post->is_published ? 'Terjadwal' : 'Draf'" /></td>
                            <td>{{ number_format($post->views, 0, ',', '.') }}</td>
                            <td><x-admin.row-actions :view="route('posts.show', $post)" :edit="route('admin.posts.edit', $post)" :delete="route('admin.posts.destroy', $post)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $posts->links() }}
@endsection
