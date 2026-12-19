@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'message' => null])

<div {{ $attributes->class('flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-12 text-center') }}>
    <span class="grid size-12 place-items-center rounded-full bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
        @svg('heroicon-o-'.$icon, 'size-6')
    </span>
    <p class="mt-4 font-semibold text-slate-700">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
