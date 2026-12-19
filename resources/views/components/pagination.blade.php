@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-12 flex items-center justify-between gap-4">
        <p class="hidden text-sm text-slate-500 sm:block">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="grid size-10 place-items-center rounded-full text-slate-300">@svg('heroicon-m-chevron-left', 'size-5')</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid size-10 place-items-center rounded-full text-slate-600 hover:bg-slate-100" aria-label="Sebelumnya">@svg('heroicon-m-chevron-left', 'size-5')</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-2 text-slate-400">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="grid size-10 place-items-center rounded-full bg-primary text-sm font-semibold text-on-primary">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="grid size-10 place-items-center rounded-full text-sm font-medium text-slate-600 hover:bg-slate-100">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid size-10 place-items-center rounded-full text-slate-600 hover:bg-slate-100" aria-label="Berikutnya">@svg('heroicon-m-chevron-right', 'size-5')</a>
                @else
                    <span class="grid size-10 place-items-center rounded-full text-slate-300">@svg('heroicon-m-chevron-right', 'size-5')</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
