{{-- Butuh x-data="lightbox(images, captions)" pada elemen induk --}}
<template x-teleport="body">
    <div x-cloak x-show="open" x-transition.opacity
         @keydown.escape.window="close()" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()"
         class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-950/95 p-4" role="dialog" aria-modal="true" aria-label="Tampilan foto">
        <button type="button" @click="close()" class="absolute top-4 right-4 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Tutup">
            @svg('heroicon-o-x-mark', 'size-6')
        </button>
        <button type="button" @click="prev()" x-show="images.length > 1" class="absolute left-3 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20 sm:left-6" aria-label="Sebelumnya">
            @svg('heroicon-o-chevron-left', 'size-6')
        </button>
        <figure class="flex max-h-full max-w-5xl flex-col items-center" @click.outside="close()">
            <img :src="images[index]" :alt="captions[index] || ''" class="max-h-[80vh] w-auto rounded-lg object-contain">
            <figcaption class="mt-4 text-center text-sm text-white/80">
                <span x-text="captions[index]"></span>
                <span class="ml-2 text-white/40" x-text="(index + 1) + ' / ' + images.length"></span>
            </figcaption>
        </figure>
        <button type="button" @click="next()" x-show="images.length > 1" class="absolute right-3 grid size-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20 sm:right-6" aria-label="Berikutnya">
            @svg('heroicon-o-chevron-right', 'size-6')
        </button>
    </div>
</template>
