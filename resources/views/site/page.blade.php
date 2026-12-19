@extends('layouts.app')

@section('title', $title)
@section('description', (string) $page?->excerpt)
@if ($page?->imageUrl())
    @section('og_image', $page->imageUrl())
@endif

@section('content')
    <x-page-header :title="$title" :subtitle="$page?->excerpt" :breadcrumbs="[config('navigation.'.$section.'.label', 'PMB') => null, $title => null]" />

    <x-section-layout :section="$section" :active="$activeKey">
        @if ($page?->imageUrl())
            <img src="{{ $page->imageUrl() }}" alt="{{ $title }}" class="mb-10 aspect-[16/8] w-full rounded-3xl object-cover">
        @endif

        @if (filled($page?->content))
            <x-prose>{!! $page->content !!}</x-prose>
        @else
            <x-empty-state icon="document-text" title="Konten sedang disiapkan" message="Informasi untuk halaman ini akan segera tersedia. Silakan hubungi kami untuk keterangan lebih lanjut." />
        @endif

        @if ($page)
            <p class="mt-12 border-t border-slate-100 pt-6 text-xs text-slate-400">Diperbarui {{ $page->updated_at->translatedFormat('d F Y') }}</p>
        @endif
    </x-section-layout>
@endsection
