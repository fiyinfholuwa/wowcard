<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'post_id' => ['required', 'exists:blog_posts,id'],
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        Comment::create([
            'blog_post_id' => $validated['post_id'],
            'name' => $validated['name'],
            'message' => $validated['message'],
        ]);

        return back()
            ->with('message', 'Your comment has been posted.')
            ->with('alert-type', 'success');
    }
}
