<?php

namespace App\Http\Controllers\Admin;

use App\Events\PostPublished;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,published,scheduled',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $post = auth()->user()->posts()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        if ($post->status === 'published') {
            event(new PostPublished($post));
        }

        return redirect()->route('admin.posts.index')->with('success', 'Пост создан успешно');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,published,scheduled',
            'scheduled_at' => [
                'nullable',
                'required_if:status,scheduled',
                'date',
                $request->status === 'scheduled' ? 'after:now' : '',
            ],
        ]);

        $wasPublished = $post->isPublished();


        $publishedAt = $post->published_at;

        if ($validated['status'] === 'published') {
            if (!$wasPublished) {
                $publishedAt = now();
            }
        } else {
            $publishedAt = null;
        }

        $post->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'published_at' => $publishedAt,
        ]);

        if ($validated['status'] === 'published' && !$wasPublished) {
            event(new PostPublished($post));
        }

        return redirect()->route('admin.posts.index')->with('success', 'Пост обновлен успешно');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Пост удален успешно');
    }

    public function publish(Post $post)
    {
        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        event(new PostPublished($post));

        return redirect()->back()->with('success', 'Пост опубликован');
    }

    public function unpublish(Post $post)
    {
        $post->update([
            'status' => 'draft',
            'published_at' => null,
            'scheduled_at' => null,
        ]);
        return redirect()->back()->with('success', 'Пост снят с публикации');
    }
}
