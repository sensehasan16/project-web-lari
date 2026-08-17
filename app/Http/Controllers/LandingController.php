<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\City;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $upcomingEvents = Event::with(['city', 'category'])
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->limit(4)
            ->get();

        // Statistik untuk count-up animation di stats bar
        $totalEvents       = Event::count();
        $totalParticipants = Registration::count();
        $totalCities       = City::count();

        return view('landing', compact(
            'upcomingEvents',
            'totalEvents',
            'totalParticipants',
            'totalCities'
        ));
    }
}
