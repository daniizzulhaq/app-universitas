@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <x-page-header title="Hubungi Kami" subtitle="Kami senang mendengar dari Anda. Kirim pertanyaan, saran, atau kunjungi kampus kami." :breadcrumbs="['Kontak' => null]" />

    <div class="container-site grid gap-12 py-12 lg:grid-cols-[1fr_1.2fr] lg:py-16">
        <div>
            <h2 class="font-display text-2xl font-semibold text-slate-900">Informasi Kontak</h2>
            <div class="mt-6 grid gap-4">
                @foreach ([
                    ['map-pin', 'Alamat', $site->get('address'), null],
                    ['phone', 'Telepon', $site->get('phone'), $site->get('phone') ? 'tel:'.preg_replace('/[^0-9+]/', '', $site->get('phone')) : null],
                    ['envelope', 'Email', $site->get('email'), $site->get('email') ? 'mailto:'.$site->get('email') : null],
                    ['clock', 'Jam Layanan', $site->get('service_hours'), null],
                ] as [$icon, $label, $value, $href])
                    @if ($value)
                        <div class="card flex gap-4 p-5">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary">@svg('heroicon-o-'.$icon, 'size-5')</span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold tracking-wide text-slate-400 uppercase">{{ $label }}</p>
                                @if ($href)
                                    <a href="{{ $href }}" class="mt-0.5 block text-sm font-medium break-words text-slate-800 hover:text-primary">{{ $value }}</a>
                                @else
                                    <p class="mt-0.5 text-sm text-slate-700">{!! nl2br(e($value)) !!}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="mt-6">@include('partials.social-links')</div>
        </div>

        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-slate-900">Kirim Pesan</h2>
            <p class="mt-1 text-sm text-slate-500">Isi formulir di bawah ini, kami akan membalas melalui email Anda.</p>

            @if (session('success'))
                <div class="mt-6 flex gap-3 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                    @svg('heroicon-o-check-circle', 'size-5 shrink-0') {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2" novalidate>
                @csrf
                {{-- Honeypot anti-spam: dibiarkan kosong oleh manusia --}}
                <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                @foreach ([['name', 'Nama lengkap', 'text', true, 'name'], ['email', 'Email', 'email', true, 'email'], ['phone', 'No. telepon / WhatsApp', 'tel', false, 'tel'], ['subject', 'Perihal', 'text', true, 'off']] as [$field, $label, $type, $required, $autocomplete])
                    <div>
                        <label for="{{ $field }}" class="form-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" @if ($required) required @endif
                               @class(['form-control py-2.5', 'border-red-400' => $errors->has($field)]) @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)<p id="{{ $field }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <label for="message" class="form-label">Pesan <span class="text-red-500">*</span></label>
                    <textarea id="message" name="message" rows="5" required @class(['form-control', 'border-red-400' => $errors->has('message')])>{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <button class="btn btn-primary btn-lg w-full sm:w-auto">@svg('heroicon-o-paper-airplane', 'size-5') Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container-site pb-16">
        @include('partials.location-card')
    </div>
@endsection
