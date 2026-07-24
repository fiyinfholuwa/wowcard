<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CardDesign;
use App\Models\CardType;
use App\Models\Location;
use App\Models\Testimonial;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(): View
    {
        $cardTypes = CardType::active()
            ->with(['designs' => fn ($query) => $query->active()])
            ->get();

        return view('frontend.shop', [
            'cardTypes' => $cardTypes,
            'locations' => Location::active()->orderBy('label')->get(),
            'trending' => CardDesign::active()->with('type')->latest()->take(3)->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $design = CardDesign::active()->with('type')->where('slug', $slug)->firstOrFail();

        $related = CardDesign::active()
            ->with('type')
            ->where('card_type_id', $design->card_type_id)
            ->where('id', '!=', $design->id)
            ->take(3)
            ->get();

        return view('frontend.shop_detail', [
            'design' => $design,
            'related' => $related,
            'locations' => Location::active()->orderBy('label')->get(),
            'testimonials' => Testimonial::active()->take(2)->get(),
        ]);
    }
}
