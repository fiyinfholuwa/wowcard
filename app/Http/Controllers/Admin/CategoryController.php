<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.category', [
            'categories' => Category::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create(['name' => $validated['name']]);

        return redirect()->route('category.view')->with('status', 'Category added successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.category_edit', [
            'category' => Category::findOrFail($id),
            'categories' => Category::latest()->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::findOrFail($id)->update(['name' => $validated['name']]);

        return redirect()->route('category.view')->with('status', 'Category updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('category.view')->with('status', 'Category deleted.');
    }
}
