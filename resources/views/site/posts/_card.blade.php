<article class="card card-hover group flex flex-col overflow-hidden">
    <a href="{{ route('posts.show', $post) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        <x-cover :src="$post->imageUrl()" :alt="$post->title" icon="newspaper" class="aspect-[16/10] w-full transition duration-500 group-hover:scale-105" />
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-x-2 text-xs text-slate-500">
            @if ($post->category)
                <a href="{{ route('posts.category', $post->category) }}" class="font-semibold text-accent-700 hover:underline">{{ $post->category->name }}</a>
                <span aria-hidden="true">•</span>
            @endif
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
        </div>
        <h3 class="mt-2 font-display text-lg leading-snug font-semibold text-slate-900">
            <a href="{{ route('posts.show', $post) }}" class="group-hover:text-primary">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm text-slate-500">{{ $post->summary() }}</p>
        <a href="{{ route('posts.show', $post) }}" class="link-arrow mt-auto pt-4">Baca selengkapnya @svg('heroicon-m-arrow-right', 'size-4')</a>
    </div>
</article>
