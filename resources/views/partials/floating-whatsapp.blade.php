@php($wa = \App\Services\SettingService::whatsappLink($site->get('whatsapp'), 'Halo, saya ingin bertanya tentang '.$site->get('site_name')))
@if ($wa)
    <a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
       class="fixed right-5 bottom-5 z-40 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-lg shadow-black/20 transition hover:scale-105">
        @svg('si-whatsapp', 'size-7')
    </a>
@endif
