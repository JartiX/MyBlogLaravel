<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->published()
            ->with(['user', 'approvedComments.user'])
            ->firstOrFail();

        return view('posts.show', compact('post'));
    }
}
