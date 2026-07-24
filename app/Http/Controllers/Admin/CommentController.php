<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        return view('admin.comment', [
            'comments' => Comment::with('post')->latest()->get(),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        Comment::findOrFail($id)->delete();

        return redirect()->route('comment.all')->with('status', 'Comment deleted.');
    }
}
