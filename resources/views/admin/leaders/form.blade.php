@extends('layouts.admin')

@section('title', $leader->exists ? 'Ubah Pimpinan' : 'Tambah Pimpinan')

@section('content')
    <x-admin.page-header :title="$leader->exists ? 'Ubah Pimpinan' : 'Tambah Pimpinan'" :back="route('admin.leaders.index')" />

    <x-admin.form-shell :action="$leader->exists ? route('admin.leaders.update', $leader) : route('admin.leaders.store')" :method="$leader->exists ? 'PUT' : 'POST'">
        <x-admin.field name="name" label="Nama lengkap & gelar" :value="$leader->name" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="position" label="Jabatan" :value="$leader->position" placeholder="Mis. Rektor" required />
            <x-admin.field name="period" label="Periode" :value="$leader->period" placeholder="Mis. 2024–2028" />
        </div>
        <x-admin.field name="bio" label="Profil singkat" type="textarea" rows="5" :value="$leader->bio" />

        <x-slot:side>
            <x-admin.field name="sort_order" label="Urutan" type="number" min="0" :value="$leader->sort_order ?? 0" />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5"><x-admin.image name="photo" label="Foto" :current="$leader->photoUrl()" aspect="aspect-[4/5]" help="Rasio potret 4:5, maks 2 MB." /></div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
