@props(['placeholder' => 'Cari…'])

<form method="GET" {{ $attributes->class('admin-search flex flex-wrap items-center gap-2') }} role="search">
    <div class="admin-search-field relative min-w-0 flex-1 sm:max-w-xs">
        @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400')
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="form-control pl-9" aria-label="{{ $placeholder }}">
    </div>
    {{ $slot }}
    <button class="btn btn-outline rounded-lg py-2">Filter</button>
    @if (request()->hasAny(['q', 'category', 'section', 'program', 'filter']))
        <a href="{{ url()->current() }}" class="text-sm text-slate-500 hover:text-slate-800">Reset</a>
    @endif
</form>
