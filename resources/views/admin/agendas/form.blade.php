@extends('layouts.admin')

@section('title', $agenda->exists ? 'Ubah Agenda' : 'Agenda Baru')

@section('content')
    <x-admin.page-header :title="$agenda->exists ? 'Ubah Agenda' : 'Agenda Baru'" :back="route('admin.agendas.index')" />

    <x-admin.form-shell :action="$agenda->exists ? route('admin.agendas.update', $agenda) : route('admin.agendas.store')" :method="$agenda->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Nama kegiatan" :value="$agenda->title" required />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field name="start_at" label="Mulai" type="datetime-local" :value="$agenda->start_at" required />
            <x-admin.field name="end_at" label="Selesai" type="datetime-local" :value="$agenda->end_at" />
        </div>
        <x-admin.field name="location" label="Lokasi" :value="$agenda->location" placeholder="Mis. Aula Utama Kampus" />
        <x-admin.editor name="description" label="Deskripsi" :value="$agenda->description" />

        <x-slot:side>
            <x-admin.field name="slug" label="Slug URL" :value="$agenda->slug" />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$agenda->is_published" />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5"><x-admin.image name="image" label="Poster / gambar" :current="$agenda->imageUrl()" /></div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
