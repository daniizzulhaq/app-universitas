<div class="container-site grid gap-10 py-12 lg:grid-cols-[1fr_300px] lg:gap-14 lg:py-16">
    <div class="min-w-0">
        {{ $slot }}
    </div>

    <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
        @if (count($group['items']))
            <nav class="card overflow-hidden" aria-label="Menu {{ $group['label'] }}">
                <div class="flex items-center gap-3 bg-primary-50 px-5 py-4">
                    <span class="grid size-9 place-items-center rounded-lg bg-primary text-on-primary">
                        @svg('heroicon-o-'.$group['icon'], 'size-5')
                    </span>
                    <p class="font-display text-lg font-semibold text-primary-900">{{ $group['label'] }}</p>
                </div>
                <ul class="p-2">
                    @foreach ($group['items'] as $item)
                        @php($isActive = $item['key'] === $active)
                        <li>
                            <a href="{{ $item['url'] }}" @class([
                                'group flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-primary text-on-primary' => $isActive,
                                'text-slate-600 hover:bg-slate-50 hover:text-primary' => ! $isActive,
                            ]) @if ($isActive) aria-current="page" @endif>
                                {{ $item['label'] }}
                                @svg('heroicon-m-chevron-right', 'size-4 opacity-50 transition group-hover:translate-x-0.5')
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        {{ $aside ?? '' }}

        @include('partials.help-card')
    </aside>
</div>
