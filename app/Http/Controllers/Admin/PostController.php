<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SyncsUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use SyncsUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $posts = Post::query()
            ->with(['category', 'author'])
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->when($request->query('category'), fn ($q, $id) => $q->where('category_id', $id))
            ->latestPublished()
            ->paginate(15)->withQueryString();

        return view('admin.posts.index', ['posts' => $posts, 'categories' => Category::orderBy('name')->pluck('name', 'id')]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post(['is_published' => true, 'published_at' => now()]),
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'posts');
        $data['published_at'] ??= now();

        $request->user()->posts()->create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->syncUpload($request, 'image', 'posts', $post->image);
        $data['published_at'] ??= $post->published_at ?? now();

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->deleteModelFiles($post, ['image']);
        $post->delete();

        return back()->with('success', 'Berita dihapus.');
    }
}
