<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardAccounting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'user' => User::where('is_admin', false)->latest()->get(),
            'CardAccounting' => CardAccounting::all(),
        ]);
    }
}
