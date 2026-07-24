<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardAccounting;
use Illuminate\View\View;

class CardAccountingController extends Controller
{
    public function index(): View
    {
        return view('admin.request', [
            'CardAccounting' => CardAccounting::with(['userFu', 'userRc'])->latest()->get(),
        ]);
    }
}
