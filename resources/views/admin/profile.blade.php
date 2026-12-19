@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
    <x-admin.page-header title="Profil Saya" subtitle="Ubah nama, email, dan kata sandi akun Anda." />

    <form method="POST" action="{{ route('admin.profile.update') }}" class="admin-card max-w-2xl">
        @csrf
        @method('PUT')
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <x-admin.field name="name" label="Nama" :value="$user->name" required />
            <x-admin.field name="email" label="Email" type="email" :value="$user->email" required />
            <div class="border-t border-slate-100 pt-5 sm:col-span-2">
                <p class="font-semibold text-slate-900">Ganti kata sandi</p>
                <p class="text-xs text-slate-500">Kosongkan jika tidak ingin mengganti.</p>
            </div>
            <x-admin.field name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" class="sm:col-span-2" />
            <x-admin.field name="password" label="Kata sandi baru" type="password" autocomplete="new-password" help="Minimal 8 karakter, berisi huruf dan angka." />
            <x-admin.field name="password_confirmation" label="Ulangi kata sandi baru" type="password" autocomplete="new-password" />
        </div>
        <div class="flex justify-end border-t border-slate-100 bg-slate-50/60 px-6 py-4">
            <button class="btn btn-primary rounded-lg">Simpan</button>
        </div>
    </form>
@endsection
