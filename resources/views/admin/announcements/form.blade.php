@extends('layouts.admin')

@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru')

@section('content')
    <x-admin.page-header :title="$announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru'" :back="route('admin.announcements.index')" />

    <x-admin.form-shell :action="$announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store')" :method="$announcement->exists ? 'PUT' : 'POST'">
        <x-admin.field name="title" label="Judul" :value="$announcement->title" required />
        <x-admin.editor name="content" label="Isi pengumuman" :value="$announcement->content" required />
        <div>
            <label for="f_attachment" class="form-label">Lampiran</label>
            @if ($announcement->attachmentUrl())
                <div class="mb-2 flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
                    <a href="{{ $announcement->attachmentUrl() }}" target="_blank" class="flex items-center gap-2 text-primary">@svg('heroicon-o-paper-clip', 'size-4') {{ basename($announcement->attachment) }}</a>
                    <label class="flex items-center gap-1.5 text-red-600"><input type="checkbox" name="remove_attachment" value="1" class="rounded border-slate-300 text-red-600"> Hapus</label>
                </div>
            @endif
            <input id="f_attachment" type="file" name="attachment" class="form-control file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-primary">
            <p class="mt-1 text-xs text-slate-500">PDF, Word, Excel, PowerPoint, gambar, atau ZIP. Maks 10 MB.</p>
        </div>

        <x-slot:side>
            <x-admin.field name="published_at" label="Tanggal terbit" type="datetime-local" :value="$announcement->published_at" />
            <x-admin.field name="expires_at" label="Berlaku sampai" type="date" :value="$announcement->expires_at" help="Kosongkan jika tidak ada batas. Setelah lewat, tidak tampil di beranda." />
            <x-admin.field name="slug" label="Slug URL" :value="$announcement->slug" />
            <x-admin.toggle name="is_important" label="Tandai penting" :checked="$announcement->is_important" />
            <x-admin.toggle name="is_published" label="Terbitkan" :checked="$announcement->is_published" />
        </x-slot:side>
    </x-admin.form-shell>
@endsection
