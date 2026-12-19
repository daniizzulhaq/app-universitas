@extends('layouts.admin')

@section('title', $page->exists ? 'Ubah Halaman' : 'Halaman Baru')

@section('content')
    <x-admin.page-header :title="$page->exists ? 'Ubah Halaman' : 'Halaman Baru'" :back="route('admin.pages.index')" />

    <x-admin.form-shell :action="$page->exists ? route('admin.pages.update', $page) : route('admin.pages.store')" :method="$page->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Judul" :value="$page->title" required />
        <x-admin.field name="excerpt" label="Ringkasan" type="textarea" rows="2" :value="$page->excerpt" help="Tampil di bawah judul dan sebagai deskripsi SEO." />
        <x-admin.editor name="content" label="Isi halaman" :value="$page->content" />

        <x-slot:side>
            <x-admin.field name="section" label="Grup menu" type="select" :options="$sections" :value="$page->section" required />
            <x-admin.field name="slug" label="Slug URL" :value="$page->slug" help="Kosongkan untuk dibuat otomatis dari judul." />
            <x-admin.field name="sort_order" label="Urutan" type="number" min="0" :value="$page->sort_order ?? 0" />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$page->is_published" />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5">
                <x-admin.image name="image" label="Gambar utama" :current="$page->imageUrl()" />
            </div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
