{{-- Kerangka form: kolom utama + kolom samping (publikasi) dengan tombol simpan --}}
@props(['action', 'method' => 'POST', 'files' => true, 'submit' => 'Simpan'])

<form method="POST" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif class="grid gap-6 lg:grid-cols-[1fr_320px]">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="admin-card space-y-5 p-5 sm:p-6">
        {{ $slot }}
    </div>

    <div class="space-y-6 lg:sticky lg:top-20 lg:self-start">
        <div class="admin-card space-y-5 p-5">
            {{ $side ?? '' }}
            <button class="btn btn-primary w-full rounded-lg">@svg('heroicon-o-check', 'size-4') {{ $submit }}</button>
        </div>
        {{ $sideExtra ?? '' }}
    </div>
</form>
