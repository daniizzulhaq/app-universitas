@extends('layouts.admin')

@section('title', $program->exists ? 'Ubah Program Studi' : 'Tambah Program Studi')

@section('content')
    <x-admin.page-header :title="$program->exists ? 'Ubah Program Studi' : 'Tambah Program Studi'" :back="route('admin.study-programs.index')" />

    <x-admin.form-shell :action="$program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store')" :method="$program->exists ? 'PUT' : 'POST'">
        <div class="grid gap-5 sm:grid-cols-[140px_1fr]">
            <x-admin.field name="degree" label="Jenjang" type="select" :options="collect(\App\Models\StudyProgram::DEGREES)->mapWithKeys(fn ($v, $k) => [$k => $k])" :value="$program->degree" required />
            <x-admin.field name="name" label="Nama program studi" :value="$program->name" placeholder="Mis. Manajemen" required />
        </div>
        <div class="grid gap-5 sm:grid-cols-3">
            <x-admin.field name="code" label="Kode prodi" :value="$program->code" />
            <x-admin.field name="accreditation" label="Akreditasi" :value="$program->accreditation" placeholder="Mis. Baik Sekali" />
            <x-admin.field name="head_name" label="Ketua program studi" :value="$program->head_name" />
        </div>
        <x-admin.field name="accreditation_sk" label="No. SK akreditasi" :value="$program->accreditation_sk" />
        <x-admin.field name="excerpt" label="Ringkasan singkat" type="textarea" rows="2" :value="$program->excerpt" help="Tampil di kartu program studi." />
        <x-admin.editor name="description" label="Profil program studi" :value="$program->description" />
        <x-admin.editor name="vision_mission" label="Visi & misi" :value="$program->vision_mission" />

        <x-slot:side>
            <x-admin.field name="sort_order" label="Urutan tampil" type="number" min="0" :value="$program->sort_order ?? 0" />
            <x-admin.field name="slug" label="Slug URL" :value="$program->slug" />
            <x-admin.toggle name="is_active" label="Aktif" :checked="$program->is_active" help="Prodi nonaktif disembunyikan dari situs." />
        </x-slot:side>
        <x-slot:sideExtra>
            <div class="admin-card p-5"><x-admin.image name="image" label="Gambar sampul" :current="$program->imageUrl()" /></div>
        </x-slot:sideExtra>
    </x-admin.form-shell>
@endsection
