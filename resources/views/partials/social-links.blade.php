@php
    $socials = array_filter([
        'instagram' => $site->get('instagram_url'),
        'facebook' => $site->get('facebook_url'),
        'youtube' => $site->get('youtube_url'),
        'tiktok' => $site->get('tiktok_url'),
    ]);
@endphp
@if ($socials)
    <div class="flex items-center gap-2">
        @foreach ($socials as $network => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"
               class="grid size-10 place-items-center rounded-full {{ $dark ?? false ? 'bg-white/10 text-white hover:bg-accent hover:text-on-accent' : 'bg-slate-100 text-slate-600 hover:bg-primary hover:text-on-primary' }} transition">
                @svg('si-'.$network, 'size-4')
            </a>
        @endforeach
    </div>
@endif
