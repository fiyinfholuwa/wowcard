<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CardDesign;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $designs = CardDesign::active()->with('type')->latest()->get();

        return view('frontend.product', [
            'designs' => $designs,
        ]);
    }
}
