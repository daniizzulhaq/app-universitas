@extends('layouts.admin')

@section('title', $lecturer->exists ? 'Ubah Dosen' : 'Tambah Dosen')

@section('content')
    <x-admin.page-header :title="$lecturer->exists ? 'Ubah Data Dosen' : 'Tambah Dosen'" :back="route('admin.lecturers.index')" />

    <x-admin.form-shell :action="$lecturer->exists ? route('admin.lecturers.update', $lecturer) : route('admin.lecturers.store')" :method="$lecturer->exists ? 'PUT' : 'POST'">
        <x-admin.field name="name" label="Nama lengkap & gelar" :value="$lecturer->name" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="nidn" label="NIDN / NIDK" :value="$lecturer->nidn" />
            <x-admin.field name="study_program_id" label="Program studi (homebase)" type="select" :options="$programs" empty="— Pilih —" :value="$lecturer->study_program_id" />
            <x-admin.field name="functional_position" label="Jabatan fungsional" :value="$lecturer->functional_position" list="positions" />
            <x-admin.field name="education" label="Pendidikan terakhir" :value="$lecturer->education" placeholder="Mis. S2 Manajemen" />
        </div>
        <datalist id="positions">
            @foreach (\App\Models\Lecturer::POSITIONS as $position)
                <option value="{{ $position }}">
            @endforeach
        </datalist>
        <x-admin.field name="expertise" label="Bidang keahlian" :value="$lecturer->expertise" />
        <x-admin.field name="email" label="Email" type="email" :value="$lecturer->email" />

        <x-slot:side>
            <x-admin.field name="sort_order" label="Urutan" type="number" min="0" :value="$lecturer->sort_order ?? 0" />
            <x-admin.toggle name="is_active" label="Aktif" :checked="$lecturer->is_active" />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5"><x-admin.image name="photo" label="Foto" :current="$lecturer->photoUrl()" aspect="aspect-square" help="Rasio 1:1, maks 2 MB." /></div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
