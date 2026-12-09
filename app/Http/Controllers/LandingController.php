<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing.index', [
            'travel' => config('travel'),
            'stats' => config('travel.stats'),
            'advantages' => config('travel.advantages'),
            'services' => config('travel.services'),
            'cars' => config('travel.cars'),
            'packages' => config('travel.packages'),
            'testimonials' => config('travel.testimonials'),
            'steps' => config('travel.steps'),
        ]);
    }
}
