<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('destinations.index', compact('destinations'));
    }

    public function show($slug)
    {
        $destination = Destination::where('slug', $slug)
            ->where('status', 'active')
            ->with(['assets', 'virtualTours', 'tourismEvents', 'conservationActivities', 'reports'])
            ->firstOrFail();
            
        $destination->incrementViewCount();

        return view('destinations.show', compact('destination'));
    }
}