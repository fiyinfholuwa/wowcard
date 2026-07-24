<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardTypeController extends Controller
{
    public function create(): View
    {
        return view('admin.cardType');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'max_deposit' => ['required', 'numeric'],
            'min_deposit' => ['required', 'numeric'],
            'card_cost' => ['required', 'numeric'],
            'message' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'image'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $iconFilename = null;
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $iconFilename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('designs'), $iconFilename);
        }

        CardType::create([
            'name' => $validated['name'],
            'max_deposit' => $validated['max_deposit'],
            'min_deposit' => $validated['min_deposit'],
            'card_cost' => $validated['card_cost'],
            'message' => $validated['message'],
            'icon' => $iconFilename,
            'status' => $validated['status'],
        ]);

        return redirect('/admin/cardType')->with('status', 'Card type created successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.cardTypeview', [
            'data' => CardType::findOrFail($id),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $cardType = CardType::where('slug', $request->input('slug'))->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'max_deposit' => ['required', 'numeric'],
            'min_deposit' => ['required', 'numeric'],
            'card_cost' => ['required', 'numeric'],
            'message' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'image'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $data = [
            'name' => $validated['name'],
            'max_deposit' => $validated['max_deposit'],
            'min_deposit' => $validated['min_deposit'],
            'card_cost' => $validated['card_cost'],
            'message' => $validated['message'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('designs'), $filename);
            $data['icon'] = $filename;
        }

        $cardType->update($data);

        return redirect('/admin/cardTypelist')->with('status', 'Card type updated successfully.');
    }

    public function index(): View
    {
        return view('admin.cardTypelist', [
            'data' => CardType::latest()->get(),
        ]);
    }
}
