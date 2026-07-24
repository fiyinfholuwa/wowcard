<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = BlogPost::active()->with('cat')->latest()->paginate(6);

        return view('frontend.blog', array_merge(
            ['blogs' => $blogs],
            $this->sidebarData()
        ));
    }

    public function category(string $category_url): View
    {
        $category_info = Category::where('category_url', $category_url)->firstOrFail();

        $blogs = BlogPost::active()
            ->where('category_id', $category_info->id)
            ->with('cat')
            ->latest()
            ->paginate(6);

        return view('frontend.blog_category', array_merge(
            ['blogs' => $blogs, 'category_info' => $category_info],
            $this->sidebarData()
        ));
    }

    public function search(Request $request): View
    {
        $searchQuery = (string) $request->query('search', '');

        $blogs = BlogPost::active()
            ->with('cat')
            ->where(function ($query) use ($searchQuery) {
                $query->where('subject', 'like', "%{$searchQuery}%")
                    ->orWhere('content', 'like', "%{$searchQuery}%");
            })
            ->latest()
            ->paginate(6);

        return view('frontend.blog_search', array_merge(
            ['blogs' => $blogs, 'searchQuery' => $searchQuery],
            $this->sidebarData()
        ));
    }

    public function detail(string $slug): View
    {
        $blog = BlogPost::active()->where('slug', $slug)->with('cat')->firstOrFail();
        $comments = $blog->comments()->latest()->get();

        return view('frontend.blog_detail', array_merge(
            ['blog' => $blog, 'comments' => $comments],
            $this->sidebarData()
        ));
    }

    private function sidebarData(): array
    {
        return [
            'categories' => Category::withCount('blogs')->orderBy('name')->get(),
            'features' => BlogPost::active()->latest()->take(5)->get(),
        ];
    }
}
