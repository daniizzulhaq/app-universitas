<section class="news-section">
    <div class="container-site">
        <x-section-heading eyebrow="CERITA DARI KAMPUS" title="Ide, inspirasi, dan kabar terkini." :link="route('posts.index')" linkLabel="Semua berita" />
        @if ($posts->isNotEmpty())
            @php($featured = $posts->first())
            <div class="news-grid">
                <a href="{{ route('posts.show', $featured) }}" class="news-feature">
                    <div class="news-feature-image"><x-cover :src="$featured->imageUrl()" :alt="$featured->title" icon="newspaper" /></div>
                    <div class="news-meta">@if ($featured->category)<span>{{ $featured->category->name }}</span>@endif<time datetime="{{ $featured->published_at?->toDateString() }}">{{ $featured->published_at?->translatedFormat('d F Y') }}</time></div>
                    <h3>{{ $featured->title }}</h3><p class="line-clamp-2">{{ $featured->summary() }}</p>
                    <span class="link-arrow mt-5 text-xs">Baca cerita @svg('heroicon-m-arrow-up-right', 'size-4')</span>
                </a>
                <div class="news-list">
                    @foreach ($posts->skip(1)->take(4) as $post)
                        <a href="{{ route('posts.show', $post) }}" class="news-list-item">
                            <x-cover :src="$post->imageUrl()" :alt="$post->title" icon="newspaper" />
                            <div class="min-w-0"><div class="news-meta">@if ($post->category)<span>{{ $post->category->name }}</span>@endif<time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d M Y') }}</time></div><h3 class="line-clamp-2">{{ $post->title }}</h3></div>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <x-empty-state icon="newspaper" title="Belum ada berita" message="Berita kampus akan tampil di sini." />
        @endif
    </div>
</section>
