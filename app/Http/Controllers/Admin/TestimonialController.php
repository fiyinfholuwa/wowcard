<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function create(): View
    {
        return view('admin.testimonial_view');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image'],
        ]);

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/testimonials'), $filename);

        Testimonial::create([
            'name' => $validated['name'],
            'content' => $validated['content'],
            'title' => $validated['title'],
            'image' => 'uploads/testimonials/'.$filename,
            'status' => 'active',
        ]);

        return redirect()->route('testimonial.all')->with('status', 'Testimonial added successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.testimonial_edit', [
            'testimonial' => Testimonial::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image'],
            'status' => ['required', 'in:active,pending'],
        ]);

        $data = [
            'name' => $validated['name'],
            'content' => $validated['content'],
            'title' => $validated['title'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/testimonials'), $filename);
            $data['image'] = 'uploads/testimonials/'.$filename;
        }

        $testimonial->update($data);

        return redirect()->route('testimonial.all')->with('status', 'Testimonial updated successfully.');
    }

    public function index(): View
    {
        return view('admin.testimonial_all', [
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        Testimonial::findOrFail($id)->delete();

        return redirect()->route('testimonial.all')->with('status', 'Testimonial deleted.');
    }
}
