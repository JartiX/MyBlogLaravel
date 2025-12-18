<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_posts' => Post::count(),
            'published_posts' => Post::where('status', 'published')->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'scheduled_posts' => Post::where('status', 'scheduled')->count(),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'total_users' => User::count(),
        ];

        $recent_posts = Post::with('user')->latest()->paginate(5);
        $pending_comments = Comment::with(['post', 'user'])->pending()->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_posts', 'pending_comments'));
    }
}
