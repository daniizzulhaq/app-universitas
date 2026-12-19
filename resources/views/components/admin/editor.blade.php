@props(['name', 'label' => null, 'value' => null, 'required' => false, 'help' => null])

@php($id = 'editor_'.$name)
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }} @if ($required)<span class="text-red-500">*</span>@endif</label>
    @endif
    <input id="{{ $id }}" type="hidden" name="{{ $name }}" value="{{ old($name, $value) }}">
    <trix-editor input="{{ $id }}" class="trix-content prose prose-sm max-w-none prose-slate"></trix-editor>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @else
        <p class="mt-1 text-xs text-slate-500">{{ $help ?? 'Seret gambar ke editor untuk menyisipkan. HTML dibersihkan otomatis saat disimpan.' }}</p>
    @enderror
</div>
