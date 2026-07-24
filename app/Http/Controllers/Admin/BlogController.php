<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function create(): View
    {
        return view('admin.blog', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'category' => ['required', 'exists:categories,id'],
            'image' => ['nullable', 'image'],
            'status' => ['required', 'in:active,archived'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/blog'), $filename);
            $imagePath = 'uploads/blog/'.$filename;
        }

        BlogPost::create([
            'subject' => $validated['subject'],
            'content' => $validated['body'] ?? '',
            'category_id' => $validated['category'],
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect('/admin/blog')->with('status', 'Blog post created successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.blogView', [
            'data' => BlogPost::findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $blog = BlogPost::findOrFail($id);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'category' => ['required', 'exists:categories,id'],
            'image' => ['nullable', 'image'],
            'status' => ['required', 'in:active,archived'],
        ]);

        $data = [
            'subject' => $validated['subject'],
            'content' => $validated['body'] ?? $blog->content,
            'category_id' => $validated['category'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/blog'), $filename);
            $data['image'] = 'uploads/blog/'.$filename;
        }

        $blog->update($data);

        return redirect('/admin/bloglist')->with('status', 'Blog post updated successfully.');
    }

    public function index(): View
    {
        return view('admin.bloglist', [
            'data' => BlogPost::with('cat')->latest()->get(),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        BlogPost::findOrFail($id)->delete();

        return redirect('/admin/bloglist')->with('status', 'Blog post deleted.');
    }
}
