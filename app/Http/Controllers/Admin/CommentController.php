<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Events\CommentApproved;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['post', 'user'])->latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['status' => 'approved']);
        event(new CommentApproved($comment));

        return redirect()->back()->with('success', 'Комментарий одобрен');
    }

    public function reject(Comment $comment)
    {
        $comment->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Комментарий отклонен');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Комментарий удален');
    }
}
