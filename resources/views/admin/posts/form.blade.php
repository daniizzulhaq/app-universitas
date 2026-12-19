@extends('layouts.admin')

@section('title', $post->exists ? 'Ubah Berita' : 'Tulis Berita')

@section('content')
    <x-admin.page-header :title="$post->exists ? 'Ubah Berita' : 'Tulis Berita'" :back="route('admin.posts.index')" />

    <x-admin.form-shell :action="$post->exists ? route('admin.posts.update', $post) : route('admin.posts.store')" :method="$post->exists ? 'PUT' : 'POST'" :submit="$post->exists ? 'Simpan Perubahan' : 'Terbitkan'">
        <x-admin.field name="title" label="Judul" :value="$post->title" required />
        <x-admin.field name="excerpt" label="Ringkasan" type="textarea" rows="2" :value="$post->excerpt" help="Opsional. Jika kosong, diambil dari awal isi berita." />
        <x-admin.editor name="content" label="Isi berita" :value="$post->content" required />

        <x-slot:side>
            <x-admin.field name="category_id" label="Kategori" type="select" :options="$categories" empty="— Tanpa kategori —" :value="$post->category_id" />
            <x-admin.field name="published_at" label="Tanggal terbit" type="datetime-local" :value="$post->published_at" help="Tanggal ke depan = terbit terjadwal." />
            <x-admin.field name="slug" label="Slug URL" :value="$post->slug" help="Kosongkan untuk dibuat otomatis." />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$post->is_published" help="Matikan untuk menyimpan sebagai draf." />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5">
                <x-admin.image name="image" label="Gambar sampul" :current="$post->imageUrl()" />
            </div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
