@extends('layouts.app')

@section('title', 'Penerimaan Mahasiswa Baru')
@section('description', (string) $site->get('pmb_info'))

@section('content')
    <x-page-header title="Penerimaan Mahasiswa Baru" :subtitle="$site->get('pmb_wave') ?: 'Mulai perjalanan akademik Anda bersama kami.'" :breadcrumbs="['PMB' => null]" />

    <div class="container-site space-y-16 py-12 lg:py-16">
        @include('partials.pmb-banner')

        <section>
            <x-section-heading eyebrow="Pilihan Program" title="Program Studi yang Dibuka" />
            @if ($programs->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        @include('site.programs._card')
                    @endforeach
                </div>
            @else
                <x-empty-state icon="academic-cap" title="Program studi belum ditambahkan" />
            @endif
        </section>

        @if ($pages->isNotEmpty())
            <section class="grid min-w-0 gap-10 lg:grid-cols-[260px_1fr]" x-data="{ tab: {{ $pages->first()->id }} }">
                <div class="min-w-0">
                    <p class="eyebrow mb-4">Informasi PMB</p>
                    <nav class="flex gap-2 overflow-x-auto lg:flex-col" role="tablist">
                        @foreach ($pages as $page)
                            <button type="button" role="tab" @click="tab = {{ $page->id }}" :aria-selected="tab === {{ $page->id }}"
                                    :class="tab === {{ $page->id }} ? 'bg-primary text-on-primary' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                    class="shrink-0 rounded-xl px-4 py-3 text-left text-sm font-semibold transition">
                                {{ $page->title }}
                            </button>
                        @endforeach
                    </nav>
                </div>
                <div>
                    @foreach ($pages as $page)
                        <div x-show="tab === {{ $page->id }}" @if (! $loop->first) x-cloak @endif role="tabpanel">
                            <h2 class="mb-6 font-display text-3xl font-semibold text-slate-900">{{ $page->title }}</h2>
                            <x-prose>{!! $page->content !!}</x-prose>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="grid gap-6 rounded-3xl bg-slate-50 p-8 sm:grid-cols-3 sm:p-10">
            <div class="sm:col-span-1">
                <h2 class="font-display text-2xl font-semibold text-slate-900">Ada pertanyaan?</h2>
                <p class="mt-2 text-sm text-slate-500">Panitia PMB siap membantu Anda.</p>
            </div>
            <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row sm:items-center sm:justify-end">
                @if ($wa = \App\Services\SettingService::whatsappLink($site->get('whatsapp'), 'Halo, saya ingin bertanya tentang pendaftaran mahasiswa baru.'))
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-lg bg-[#25D366] text-white hover:brightness-95">@svg('si-whatsapp', 'size-5') Chat WhatsApp</a>
                @endif
                <a href="{{ route('contact') }}" class="btn btn-outline btn-lg">Kirim Pesan</a>
            </div>
        </section>
    </div>
@endsection
