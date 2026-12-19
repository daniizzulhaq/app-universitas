@extends('layouts.admin')

@section('title', $album->exists ? 'Ubah Album' : 'Album Baru')

@section('content')
    <x-admin.page-header :title="$album->exists ? 'Ubah Album' : 'Album Baru'" :back="route('admin.albums.index')" />

    <x-admin.form-shell :action="$album->exists ? route('admin.albums.update', $album) : route('admin.albums.store')" :method="$album->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Judul album" :value="$album->title" required />
        <x-admin.field name="description" label="Deskripsi" type="textarea" rows="3" :value="$album->description" />
        <div x-data="{ count: 0 }">
            <label for="f_photos" class="form-label">{{ $album->exists ? 'Tambah foto' : 'Foto' }}</label>
            <label for="f_photos" class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-600 hover:border-primary hover:bg-primary-50">
                @svg('heroicon-o-photo', 'size-8 text-slate-400')
                <span x-text="count ? count + ' foto dipilih' : 'Klik untuk memilih beberapa foto sekaligus'"></span>
                <span class="text-xs text-slate-400">JPG, PNG, WEBP. Maks 4 MB per foto, 30 foto per unggahan.</span>
            </label>
            <input id="f_photos" type="file" name="photos[]" accept="image/*" multiple class="sr-only" @change="count = $event.target.files.length">
            @error('photos.*')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <x-slot:side>
            <x-admin.field name="event_date" label="Tanggal kegiatan" type="date" :value="$album->event_date" />
            <x-admin.field name="slug" label="Slug URL" :value="$album->slug" />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$album->is_published" />
        </x-slot:side>
    </x-admin.form-shell>

    @if ($album->exists)
        <div class="admin-card mt-6 p-5 sm:p-6">
            <h2 class="mb-4 font-semibold text-slate-900">Foto dalam album ({{ $album->photos->count() }})</h2>
            @if ($album->photos->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($album->photos as $photo)
                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            <form method="POST" action="{{ route('admin.photos.update', $photo) }}" class="flex gap-2 p-2">
                                @csrf
                                @method('PUT')
                                <input name="caption" value="{{ $photo->caption }}" placeholder="Keterangan…" class="form-control text-xs" aria-label="Keterangan foto">
                                <input name="sort_order" type="number" min="0" value="{{ $photo->sort_order }}" class="form-control w-16 text-xs" aria-label="Urutan" title="Urutan">
                                <button class="grid size-9 shrink-0 place-items-center rounded-lg bg-primary-50 text-primary hover:bg-primary hover:text-on-primary" title="Simpan">@svg('heroicon-o-check', 'size-4')</button>
                            </form>
                            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')" class="border-t border-slate-100">
                                @csrf
                                @method('DELETE')
                                <button class="flex w-full items-center justify-center gap-1 py-2 text-xs font-medium text-red-600 hover:bg-red-50">@svg('heroicon-o-trash', 'size-3.5') Hapus foto</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada foto. Unggah lewat isian "Tambah foto" di atas.</p>
            @endif
        </div>
    @endif
@endsection
