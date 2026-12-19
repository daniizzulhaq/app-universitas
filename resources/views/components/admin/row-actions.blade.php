@props(['edit' => null, 'delete' => null, 'view' => null, 'confirm' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.'])

<div class="flex items-center justify-end gap-1">
    @if ($view)
        <a href="{{ $view }}" target="_blank" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900" title="Lihat di situs">@svg('heroicon-o-arrow-top-right-on-square', 'size-4')</a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-primary-50 hover:text-primary" title="Ubah">@svg('heroicon-o-pencil-square', 'size-4')</a>
    @endif
    @if ($delete)
        <form method="POST" action="{{ $delete }}" onsubmit="return confirm(@js($confirm))">
            @csrf
            @method('DELETE')
            <button class="grid size-8 place-items-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600" title="Hapus">@svg('heroicon-o-trash', 'size-4')</button>
        </form>
    @endif
</div>
