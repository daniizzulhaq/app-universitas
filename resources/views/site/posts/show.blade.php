@extends('layouts.app')

@section('title', $post->title)
@section('description', $post->summary(170))
@if ($post->imageUrl())
    @section('og_image', $post->imageUrl())
@endif

@section('content')
    <article>
        <header class="bg-slate-50 pt-10 pb-28 lg:pt-14">
            <div class="container-site max-w-4xl">
                <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-sm text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                    @svg('heroicon-m-chevron-right', 'size-4 opacity-50')
                    <a href="{{ route('posts.index') }}" class="hover:text-primary">Berita</a>
                    @if ($post->category)
                        @svg('heroicon-m-chevron-right', 'size-4 opacity-50')
                        <a href="{{ route('posts.category', $post->category) }}" class="hover:text-primary">{{ $post->category->name }}</a>
                    @endif
                </nav>
                <h1 class="font-display text-3xl leading-tight font-semibold text-balance text-slate-900 sm:text-4xl lg:text-5xl">{{ $post->title }}</h1>
                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
                    <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-calendar', 'size-4') <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->translatedFormat('l, d F Y') }}</time></span>
                    @if ($post->author)
                        <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-user', 'size-4') {{ $post->author->name }}</span>
                    @endif
                    <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-eye', 'size-4') {{ number_format($post->views + 1, 0, ',', '.') }} kali dibaca</span>
                </div>
            </div>
        </header>

        <div class="container-site max-w-4xl">
            @if ($post->imageUrl())
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="-mt-20 aspect-[16/9] w-full rounded-3xl object-cover shadow-xl">
            @else
                <div class="-mt-20"></div>
            @endif

            <x-prose class="mt-10 prose-lg">{!! $post->content !!}</x-prose>

            <div class="mt-12 flex flex-col gap-4 border-y border-slate-200 py-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-semibold text-slate-700">Bagikan berita ini</p>
                @php($shareUrl = urlencode(url()->current()))
                <div class="flex gap-2">
                    <a href="https://wa.me/?text={{ urlencode($post->title.' ') }}{{ $shareUrl }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full bg-slate-100 text-slate-600 hover:bg-[#25D366] hover:text-white" aria-label="Bagikan ke WhatsApp">@svg('si-whatsapp', 'size-4')</a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full bg-slate-100 text-slate-600 hover:bg-[#1877F2] hover:text-white" aria-label="Bagikan ke Facebook">@svg('si-facebook', 'size-4')</a>
                    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full bg-slate-100 text-slate-600 hover:bg-slate-900 hover:text-white" aria-label="Bagikan ke X">@svg('heroicon-o-share', 'size-4')</a>
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="container-site py-16">
            <x-section-heading title="Berita Terkait" :link="route('posts.index')" />
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $post)
                    @include('site.posts._card')
                @endforeach
            </div>
        </section>
    @endif
@endsection
