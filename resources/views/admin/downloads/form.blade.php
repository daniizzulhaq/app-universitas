@extends('layouts.admin')

@section('title', $download->exists ? 'Ubah Dokumen' : 'Unggah Dokumen')

@section('content')
    <x-admin.page-header :title="$download->exists ? 'Ubah Dokumen' : 'Unggah Dokumen'" :back="route('admin.downloads.index')" />

    <x-admin.form-shell :action="$download->exists ? route('admin.downloads.update', $download) : route('admin.downloads.store')" :method="$download->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Judul dokumen" :value="$download->title" required />
        <x-admin.field name="description" label="Keterangan" type="textarea" rows="3" :value="$download->description" />
        <div>
            <label for="f_file" class="form-label">Berkas @unless ($download->exists)<span class="text-red-500">*</span>@endunless</label>
            @if ($download->exists)
                <p class="mb-2 rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">Berkas saat ini: <strong>{{ $download->file_name }}</strong> ({{ $download->humanSize() }}). Pilih berkas baru untuk mengganti.</p>
            @endif
            <input id="f_file" type="file" name="file" @required(! $download->exists) class="form-control file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-primary">
            @error('file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@else<p class="mt-1 text-xs text-slate-500">PDF, Office, ZIP/RAR, atau gambar. Maks 20 MB.</p>@enderror
        </div>

        <x-slot:side>
            <div>
                <x-admin.field name="category" label="Kategori" :value="$download->category" list="download-categories" placeholder="Mis. Formulir, Panduan" />
                <datalist id="download-categories">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
            </div>
            <x-admin.field name="slug" label="Slug URL" :value="$download->slug" />
            <x-admin.toggle name="is_published" label="Tampilkan di situs" :checked="$download->is_published" />
        </x-slot:side>
    </x-admin.form-shell>
@endsection
