@extends('layouts.admin')

@section('title', $calendar->exists ? 'Ubah Kegiatan Kalender' : 'Tambah Kegiatan Kalender')

@section('content')
    <x-admin.page-header :title="$calendar->exists ? 'Ubah Kegiatan Kalender' : 'Tambah Kegiatan Kalender'" :back="route('admin.calendars.index')" />

    <x-admin.form-shell :action="$calendar->exists ? route('admin.calendars.update', $calendar) : route('admin.calendars.store')" :method="$calendar->exists ? 'PUT' : 'POST'" :files="false">
        <x-admin.field name="title" label="Nama kegiatan" :value="$calendar->title" placeholder="Mis. Ujian Tengah Semester" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="start_date" label="Tanggal mulai" type="date" :value="$calendar->start_date" required />
            <x-admin.field name="end_date" label="Tanggal selesai" type="date" :value="$calendar->end_date" />
        </div>
        <x-admin.field name="description" label="Keterangan" :value="$calendar->description" />

        <x-slot:side>
            <x-admin.field name="academic_year" label="Tahun akademik" :value="$calendar->academic_year" placeholder="2026/2027" required />
            <x-admin.field name="semester" label="Semester" type="select" :options="['Ganjil' => 'Ganjil', 'Genap' => 'Genap', 'Pendek' => 'Pendek']" empty="— Umum —" :value="$calendar->semester" />
        </x-slot:side>
    </x-admin.form-shell>
@endsection
