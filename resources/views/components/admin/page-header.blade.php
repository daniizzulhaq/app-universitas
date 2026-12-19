@props(['title', 'subtitle' => null, 'back' => null])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-3">
        @if ($back)
            <a href="{{ $back }}" class="grid size-9 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-slate-900" aria-label="Kembali">
                @svg('heroicon-m-arrow-left', 'size-5')
            </a>
        @endif
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endif
</div>
