<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Events\CommentCreated;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $rules = [
            'content' => 'required|min:3|max:1000',
        ];

        if (!auth()->check()) {
            $rules['author_name'] = 'required|max:255';
            $rules['author_email'] = 'required|email|max:255';
        }

        $validated = $request->validate($rules);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'author_name' => auth()->check() ? auth()->user()->name : $request->author_name,
            'author_email' => auth()->check() ? auth()->user()->email : $request->author_email,
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        event(new CommentCreated($comment));

        return redirect()->back()->with('success', 'Комментарий отправлен на модерацию');
    }
}
