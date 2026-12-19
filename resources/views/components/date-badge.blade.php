@props(['date'])

<div {{ $attributes->class('flex w-14 shrink-0 flex-col items-center overflow-hidden rounded-xl border border-slate-200 bg-white text-center') }}>
    <span class="w-full bg-primary py-0.5 text-[10px] font-bold tracking-wider text-on-primary uppercase">{{ $date->translatedFormat('M') }}</span>
    <span class="py-1 font-display text-xl leading-none font-semibold text-slate-900">{{ $date->format('d') }}</span>
    <span class="pb-1 text-[10px] text-slate-400">{{ $date->format('Y') }}</span>
</div>
