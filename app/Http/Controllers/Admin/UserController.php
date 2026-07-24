<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardAccounting;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(int $usr): View
    {
        return view('admin.userView', [
            'user' => User::findOrFail($usr),
            'recard' => CardAccounting::with(['userFu', 'userRc'])->where('rc_user_id', $usr)->get(),
            'fucard' => CardAccounting::with(['userFu', 'userRc'])->where('fu_user_id', $usr)->get(),
        ]);
    }
}
