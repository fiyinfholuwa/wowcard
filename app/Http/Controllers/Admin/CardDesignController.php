<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardDesign;
use App\Models\CardType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardDesignController extends Controller
{
    public function create(): View
    {
        return view('admin.cardDesign', [
            'CardType' => CardType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'design' => ['nullable', 'image'],
            'card_types_id' => ['required', 'exists:card_types,id'],
            'status' => ['required', 'in:active,archived'],
        ]);

        $designFilename = null;
        if ($request->hasFile('design')) {
            $file = $request->file('design');
            $designFilename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('designs'), $designFilename);
        }

        CardDesign::create([
            'label' => $validated['label'],
            'design' => $designFilename,
            'card_type_id' => $validated['card_types_id'],
            'status' => $validated['status'],
        ]);

        return redirect('/admin/cardDesign')->with('status', 'Card design created successfully.');
    }

    public function edit(int $id): View
    {
        return view('admin.cardDesignview', [
            'data' => CardDesign::with('type')->findOrFail($id),
            'CardType' => CardType::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $design = CardDesign::where('slug', $request->input('slug'))->firstOrFail();

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'design' => ['nullable', 'image'],
            'card_types_id' => ['required', 'exists:card_types,id'],
            'status' => ['required', 'in:active,archived'],
        ]);

        $data = [
            'label' => $validated['label'],
            'card_type_id' => $validated['card_types_id'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('design')) {
            $file = $request->file('design');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('designs'), $filename);
            $data['design'] = $filename;
        }

        $design->update($data);

        return redirect('/admin/cardDesignlist')->with('status', 'Card design updated successfully.');
    }

    public function index(): View
    {
        return view('admin.cardDesignlist', [
            'data' => CardDesign::with('type')->latest()->get(),
        ]);
    }
}
