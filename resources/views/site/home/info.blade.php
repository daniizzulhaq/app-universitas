<section class="campus-info">
    <div class="container-site info-grid">
        <div>
            <p class="eyebrow mb-4">TETAP TERINFORMASI</p>
            <div class="info-heading"><h2>Pengumuman</h2><a href="{{ route('announcements.index') }}" class="link-arrow">Lihat semua @svg('heroicon-m-arrow-up-right', 'size-4')</a></div>
            @forelse ($announcements as $item)
                <a href="{{ route('announcements.show', $item) }}" class="info-entry">
                    <x-date-badge :date="$item->published_at ?? $item->created_at" />
                    <div class="min-w-0">@if ($item->is_important)<span class="chip mb-1 bg-red-50 text-red-700">Penting</span>@endif<h3>{{ $item->title }}</h3><p class="line-clamp-1">{{ $item->summary(100) }}</p></div>
                </a>
            @empty
                <x-empty-state icon="megaphone" title="Belum ada pengumuman aktif" />
            @endforelse
        </div>
        <div>
            <p class="eyebrow mb-4">CATAT TANGGALNYA</p>
            <div class="info-heading"><h2>Agenda Kampus</h2><a href="{{ route('agendas.index') }}" class="link-arrow">Lihat semua @svg('heroicon-m-arrow-up-right', 'size-4')</a></div>
            @forelse ($agendas as $agenda)
                <a href="{{ route('agendas.show', $agenda) }}" class="info-entry">
                    <x-date-badge :date="$agenda->start_at" />
                    <div class="min-w-0"><h3>{{ $agenda->title }}</h3><p class="flex flex-wrap items-center gap-x-3 gap-y-1"><span class="inline-flex items-center gap-1">@svg('heroicon-o-clock', 'size-3') {{ $agenda->start_at->format('H.i') }} WIB</span>@if ($agenda->location)<span class="inline-flex items-center gap-1">@svg('heroicon-o-map-pin', 'size-3') {{ $agenda->location }}</span>@endif</p></div>
                </a>
            @empty
                <x-empty-state icon="calendar-days" title="Belum ada agenda mendatang" />
            @endforelse
        </div>
    </div>
</section>
