<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function create(): View
    {
        return view('admin.location');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'delivery_fee' => ['required', 'numeric'],
            'status' => ['required', 'in:active,archived'],
        ]);

        Location::create($validated);

        return redirect('/admin/location')->with('status', 'Location created successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.locationview', [
            'data' => Location::findOrFail($id),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $location = Location::where('slug', $request->input('slug'))->firstOrFail();

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'delivery_fee' => ['required', 'numeric'],
            'status' => ['required', 'in:active,archived'],
        ]);

        $location->update($validated);

        return redirect('/admin/locationlist')->with('status', 'Location updated successfully.');
    }

    public function index(): View
    {
        return view('admin.locationlist', [
            'data' => Location::latest()->get(),
        ]);
    }
}
