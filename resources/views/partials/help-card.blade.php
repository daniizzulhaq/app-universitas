<div class="relative overflow-hidden rounded-2xl bg-primary-900 p-6 text-white">
    <div class="bg-dots absolute inset-0 opacity-60"></div>
    <div class="relative">
        <p class="font-display text-lg font-semibold">Butuh bantuan?</p>
        <p class="mt-1 text-sm text-white/70">Tim layanan kami siap membantu pertanyaan seputar akademik dan pendaftaran.</p>
        <div class="mt-4 flex flex-col gap-2 text-sm">
            @if ($site->get('phone'))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->get('phone')) }}" class="flex items-center gap-2 text-white/90 hover:text-accent">
                    @svg('heroicon-o-phone', 'size-4') {{ $site->get('phone') }}
                </a>
            @endif
            @if ($site->get('email'))
                <a href="mailto:{{ $site->get('email') }}" class="flex items-center gap-2 break-all text-white/90 hover:text-accent">
                    @svg('heroicon-o-envelope', 'size-4 shrink-0') {{ $site->get('email') }}
                </a>
            @endif
        </div>
        <a href="{{ route('contact') }}" class="btn btn-accent mt-5 w-full">Hubungi Kami</a>
    </div>
</div>
