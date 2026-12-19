@props(['name', 'label' => 'Gambar', 'current' => null, 'help' => 'JPG, PNG, atau WEBP. Maks 4 MB.', 'accept' => 'image/*', 'aspect' => 'aspect-video'])

<div x-data="imagePreview(@js($current))" {{ $attributes->only('class') }}>
    <span class="form-label">{{ $label }}</span>
    <div class="overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
        <template x-if="preview">
            <div class="relative">
                <img :src="preview" alt="Pratinjau" class="{{ $aspect }} w-full object-contain bg-[repeating-conic-gradient(#f1f5f9_0_25%,#fff_0_50%)] bg-[length:16px_16px]">
                <button type="button" @click="clear()" class="absolute top-2 right-2 grid size-8 place-items-center rounded-full bg-white/90 text-red-600 shadow hover:bg-white" aria-label="Hapus gambar">
                    @svg('heroicon-o-trash', 'size-4')
                </button>
            </div>
        </template>
        <label class="flex cursor-pointer items-center justify-center gap-2 px-4 py-4 text-sm font-medium text-slate-600 hover:bg-slate-100">
            @svg('heroicon-o-arrow-up-tray', 'size-5')
            <span x-text="preview ? 'Ganti gambar' : 'Pilih gambar'"></span>
            <input x-ref="input" type="file" name="{{ $name }}" accept="{{ $accept }}" class="sr-only" @change="pick($event)">
        </label>
    </div>
    <input type="hidden" name="remove_{{ $name }}" :value="removed ? 1 : 0">
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @else
        <p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
    @enderror
</div>
