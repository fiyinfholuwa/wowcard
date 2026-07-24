<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('frontend.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('form_botcheck')) {
            return back()
                ->with('message', 'Your message has been sent. We will get back to you shortly.')
                ->with('alert-type', 'success');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        Contact::create($validated);

        return back()
            ->with('message', 'Your message has been sent. We will get back to you shortly.')
            ->with('alert-type', 'success');
    }
}
