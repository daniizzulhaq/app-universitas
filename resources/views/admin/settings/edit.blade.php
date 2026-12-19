@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <x-admin.page-header title="Pengaturan Situs" subtitle="Identitas kampus dipakai di seluruh halaman situs." />

    <div class="grid gap-6 lg:grid-cols-[220px_1fr]">
        <nav class="admin-card flex gap-1 overflow-x-auto p-2 lg:flex-col lg:self-start" aria-label="Grup pengaturan">
            @foreach ($groups as $key => $group)
                <a href="{{ route('admin.settings.edit', $key) }}" @class(['flex shrink-0 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition', 'bg-primary text-on-primary' => $key === $activeGroup, 'text-slate-600 hover:bg-slate-100' => $key !== $activeGroup])>
                    @svg('heroicon-o-'.$group['icon'], 'size-5') {{ $group['label'] }}
                </a>
            @endforeach
        </nav>

        <form method="POST" action="{{ route('admin.settings.update', $activeGroup) }}" enctype="multipart/form-data" class="admin-card">
            @csrf
            @method('PUT')
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">{{ $groups[$activeGroup]['label'] }}</h2>
            </div>
            <div class="grid gap-5 p-6 md:grid-cols-2">
                @foreach ($groups[$activeGroup]['fields'] as $key => $field)
                    @php($value = $values[$key] ?? null)
                    @switch($field['type'])
                        @case('image')
                            <x-admin.image :name="$key" :label="$field['label']" :current="$value ? \App\Support\Media::url($value) : null" :help="$field['help'] ?? 'PNG, JPG, WEBP, atau SVG.'" aspect="h-40" />
                            @break
                        @case('toggle')
                            <x-admin.toggle :name="$key" :label="$field['label']" :checked="(bool) $value" :help="$field['help'] ?? null" class="md:col-span-2 rounded-xl border border-slate-200 p-4" />
                            @break
                        @case('color')
                            <div x-data="{ color: @js(old($key, $value ?: $field['default'])) }">
                                <label for="f_{{ $key }}" class="form-label">{{ $field['label'] }}</label>
                                <div class="flex items-center gap-3">
                                    <input type="color" x-model="color" class="h-10 w-14 cursor-pointer rounded-lg border border-slate-300 bg-white p-1" aria-label="Pilih {{ strtolower($field['label']) }}">
                                    <input id="f_{{ $key }}" type="text" name="{{ $key }}" x-model="color" pattern="^#[0-9a-fA-F]{6}$" class="form-control font-mono uppercase">
                                    <span class="grid h-10 shrink-0 place-items-center rounded-lg px-3 text-xs font-semibold" :style="`background:${color}`">
                                        <span class="mix-blend-difference text-white">Aa</span>
                                    </span>
                                </div>
                                @error($key)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            @break
                        @case('maps')
                            <x-admin.field :name="$key" :label="$field['label']" type="textarea" rows="3" :value="$value" :help="$field['help'] ?? null" class="md:col-span-2" />
                            @if ($value)
                                <iframe src="{{ $value }}" class="h-56 w-full rounded-xl border border-slate-200 md:col-span-2" loading="lazy" title="Pratinjau peta"></iframe>
                            @endif
                            @break
                        @case('textarea')
                            <x-admin.field :name="$key" :label="$field['label']" type="textarea" rows="3" :value="$value" :placeholder="$field['default'] ?? null" :help="$field['help'] ?? null" class="md:col-span-2" />
                            @break
                        @default
                            <x-admin.field :name="$key" :label="$field['label']" :type="$field['type']" :value="$value" :placeholder="$field['default'] ?? null" :help="$field['help'] ?? null" />
                    @endswitch
                @endforeach
            </div>
            <div class="flex items-center justify-between gap-4 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                <p class="text-xs text-slate-500">Kosongkan isian untuk memakai teks bawaan.</p>
                <button class="btn btn-primary rounded-lg">@svg('heroicon-o-check', 'size-4') Simpan Pengaturan</button>
            </div>
        </form>
    </div>
@endsection
