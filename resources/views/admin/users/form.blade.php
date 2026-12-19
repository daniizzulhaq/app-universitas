@extends('layouts.admin')

@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
    <x-admin.page-header :title="$user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna'" :back="route('admin.users.index')" />

    <x-admin.form-shell :action="$user->exists ? route('admin.users.update', $user) : route('admin.users.store')" :method="$user->exists ? 'PUT' : 'POST'" :files="false">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="name" label="Nama" :value="$user->name" required />
            <x-admin.field name="email" label="Email" type="email" :value="$user->email" required autocomplete="off" />
            <x-admin.field name="password" label="Kata sandi" type="password" :required="! $user->exists" autocomplete="new-password"
                           :help="$user->exists ? 'Kosongkan jika tidak diganti. Min. 8 karakter, huruf & angka.' : 'Min. 8 karakter, huruf & angka.'" />
            <x-admin.field name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" />
        </div>

        <x-slot:side>
            @if ($user->is(auth()->user()))
                <p class="rounded-lg bg-slate-50 p-3 text-xs text-slate-500">Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.</p>
                <input type="hidden" name="role" value="admin">
                <input type="hidden" name="is_active" value="1">
            @else
                <x-admin.field name="role" label="Peran" type="select" :options="\App\Models\User::ROLES" :value="$user->role" required />
                <x-admin.toggle name="is_active" label="Akun aktif" :checked="$user->is_active" />
            @endif
        </x-slot:side>
    </x-admin.form-shell>
@endsection
