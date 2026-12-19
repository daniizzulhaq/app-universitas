<div class="card flex items-start gap-4 p-4">
    @if ($lecturer->photoUrl())
        <img src="{{ $lecturer->photoUrl() }}" alt="{{ $lecturer->name }}" loading="lazy" class="size-16 shrink-0 rounded-xl object-cover">
    @else
        <span class="grid size-16 shrink-0 place-items-center rounded-xl bg-primary-50 font-display text-xl font-semibold text-primary">
            {{ \Illuminate\Support\Str::of($lecturer->name)->explode(' ')->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}
        </span>
    @endif
    <div class="min-w-0">
        <p class="font-semibold leading-snug text-slate-900">{{ $lecturer->name }}</p>
        @if ($lecturer->nidn)
            <p class="mt-0.5 text-xs text-slate-500">NIDN {{ $lecturer->nidn }}</p>
        @endif
        <div class="mt-2 flex flex-wrap gap-1.5">
            @if ($lecturer->functional_position)
                <span class="chip bg-primary-50 text-primary-700">{{ $lecturer->functional_position }}</span>
            @endif
            @if ($lecturer->education)
                <span class="chip bg-slate-100 text-slate-600">{{ $lecturer->education }}</span>
            @endif
        </div>
        @if ($lecturer->expertise)
            <p class="mt-2 line-clamp-2 text-xs text-slate-500">Bidang: {{ $lecturer->expertise }}</p>
        @endif
    </div>
</div>
