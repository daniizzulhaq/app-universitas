@extends('layouts.app')

@section('title', $category ? 'Berita: '.$category->name : 'Berita')

@section('content')
    <x-page-header :title="$category ? $category->name : 'Berita Kampus'" subtitle="Kabar terbaru seputar kegiatan, prestasi, dan informasi kampus."
                   :breadcrumbs="$category ? ['Informasi' => null, 'Berita' => route('posts.index'), $category->name => null] : ['Informasi' => null, 'Berita' => null]" />

    <div class="container-site py-12 lg:py-16">
        <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <nav class="flex flex-wrap gap-2" aria-label="Kategori berita">
                <a href="{{ route('posts.index') }}" @class(['rounded-full px-4 py-2 text-sm font-semibold transition', 'bg-primary text-on-primary' => ! $category, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => $category])>Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('posts.category', $cat) }}" @class(['rounded-full px-4 py-2 text-sm font-semibold transition', 'bg-primary text-on-primary' => $category?->is($cat), 'bg-slate-100 text-slate-600 hover:bg-slate-200' => ! $category?->is($cat)])>
                        {{ $cat->name }} <span class="opacity-60">{{ $cat->posts_count }}</span>
                    </a>
                @endforeach
            </nav>
            <form method="GET" class="flex w-full gap-2 lg:w-80" role="search">
                <label for="q" class="sr-only">Cari berita</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita…" class="form-control rounded-full px-5">
                <button class="btn btn-primary" aria-label="Cari">@svg('heroicon-o-magnifying-glass', 'size-5')</button>
            </form>
        </div>

        @if ($posts->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @include('site.posts._card')
                @endforeach
            </div>
            {{ $posts->links() }}
        @else
            <x-empty-state icon="newspaper" title="Belum ada berita" :message="request('q') ? 'Tidak ada berita yang cocok dengan pencarian Anda.' : null" />
        @endif
    </div>
@endsection
