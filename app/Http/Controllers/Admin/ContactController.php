<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('admin.contacts', [
            'all_messages' => Contact::latest()->get(),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        Contact::findOrFail($id)->delete();

        return redirect()->route('contact.all')->with('status', 'Message deleted.');
    }
}
