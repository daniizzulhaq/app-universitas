@extends('layouts.admin')

@section('title', $achievement->exists ? 'Ubah Prestasi' : 'Tambah Prestasi')

@section('content')
    <x-admin.page-header :title="$achievement->exists ? 'Ubah Prestasi' : 'Tambah Prestasi'" :back="route('admin.achievements.index')" />

    <x-admin.form-shell :action="$achievement->exists ? route('admin.achievements.update', $achievement) : route('admin.achievements.store')" :method="$achievement->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Nama kompetisi / prestasi" :value="$achievement->title" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="student_name" label="Nama mahasiswa / tim" :value="$achievement->student_name" required />
            <x-admin.field name="study_program_id" label="Program studi" type="select" :options="$programs" empty="— Pilih —" :value="$achievement->study_program_id" />
            <x-admin.field name="rank" label="Peringkat" :value="$achievement->rank" placeholder="Mis. Juara 1" />
            <x-admin.field name="organizer" label="Penyelenggara" :value="$achievement->organizer" />
        </div>
        <x-admin.editor name="description" label="Cerita / keterangan" :value="$achievement->description" />

        <x-slot:side>
            <x-admin.field name="level" label="Tingkat" type="select" :options="array_combine(\App\Models\Achievement::LEVELS, \App\Models\Achievement::LEVELS)" empty="— Pilih —" :value="$achievement->level" />
            <x-admin.field name="achieved_at" label="Tanggal" type="date" :value="$achievement->achieved_at" />
            <x-admin.field name="slug" label="Slug URL" :value="$achievement->slug" />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$achievement->is_published" />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5"><x-admin.image name="image" label="Foto" :current="$achievement->imageUrl()" /></div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
