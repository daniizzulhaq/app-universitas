<a href="{{ route('achievements.show', $achievement) }}" class="card card-hover group flex flex-col overflow-hidden">
    <div class="relative">
        <x-cover :src="$achievement->imageUrl()" :alt="$achievement->title" icon="trophy" class="aspect-[16/10] w-full" />
        @if ($achievement->level)
            <span class="chip absolute top-3 left-3 bg-white/95 text-slate-800 shadow-sm">@svg('heroicon-s-trophy', 'size-3.5 text-accent') {{ $achievement->level }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        @if ($achievement->rank)
            <p class="text-sm font-bold text-accent-700">{{ $achievement->rank }}</p>
        @endif
        <h3 class="mt-1 line-clamp-2 font-display text-lg leading-snug font-semibold text-slate-900 group-hover:text-primary">{{ $achievement->title }}</h3>
        <p class="mt-3 text-sm text-slate-600">{{ $achievement->student_name }}</p>
        <p class="mt-auto pt-3 text-xs text-slate-400">
            {{ $achievement->studyProgram?->fullName() }}{{ $achievement->studyProgram && $achievement->achieved_at ? ' · ' : '' }}{{ $achievement->achieved_at?->translatedFormat('F Y') }}
        </p>
    </div>
</a>
