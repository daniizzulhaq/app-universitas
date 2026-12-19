@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="bg-grid-soft">
        <div class="container-site flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
            <p class="font-display text-8xl font-semibold text-primary-200">404</p>
            <h1 class="mt-4 font-display text-3xl font-semibold text-slate-900">Halaman tidak ditemukan</h1>
            <p class="mt-3 max-w-md text-slate-500">Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Kembali ke Beranda</a>
                <a href="{{ route('search') }}" class="btn btn-outline btn-lg">Cari di situs</a>
            </div>
        </div>
    </section>
@endsection
