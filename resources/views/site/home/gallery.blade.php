{{-- 9. GALERI (6 foto terbaru) --}}
@if ($photos->isNotEmpty())
    @php($captions = $photos->map(fn ($p) => $p->caption ?: $p->album->title)->values())
    <section class="py-20 lg:py-24" x-data="lightbox(@js($photos->map->url()->values()), @js($captions))">
        <div class="container-site">
            <x-section-heading eyebrow="Dokumentasi" title="Galeri Kegiatan" :link="route('gallery.index')" linkLabel="Lihat galeri" />
            <div class="grid auto-rows-[150px] grid-cols-2 gap-3 sm:auto-rows-[200px] md:grid-cols-4">
                @foreach ($photos as $i => $photo)
                    <button type="button" @click="show({{ $i }})" @class([
                        'group relative overflow-hidden rounded-2xl bg-slate-100 focus-visible:ring-4 focus-visible:ring-accent',
                        'col-span-2 row-span-2' => $i === 0,
                        'md:col-span-2' => $i === 5,
                    ]) aria-label="Perbesar foto: {{ $captions[$i] }}">
                        <img src="{{ $photo->url() }}" alt="{{ $captions[$i] }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 text-left text-xs font-medium text-white opacity-0 transition group-hover:opacity-100">{{ $captions[$i] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
        @include('partials.lightbox')
    </section>
@endif
