<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request, ?Category $category = null): View
    {
        $posts = Post::query()
            ->published()
            ->with('category')
            ->when($category, fn ($q) => $q->whereBelongsTo($category))
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->latestPublished()
            ->paginate(9)->withQueryString();

        return view('site.posts.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => $this->categories(),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);

        Post::query()->whereKey($post->id)->increment('views');
        $post->load(['category', 'author']);

        return view('site.posts.show', [
            'post' => $post,
            'related' => Post::query()->published()->with('category')
                ->whereKeyNot($post->id)
                ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
                ->latestPublished()->take(3)->get(),
            'latest' => Post::query()->published()->whereKeyNot($post->id)->latestPublished()->take(5)->get(),
            'categories' => $this->categories(),
        ]);
    }

    private function categories()
    {
        return Category::query()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $c) => $c->posts_count > 0);
    }
}
