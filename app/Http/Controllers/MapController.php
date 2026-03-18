<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('status', 'active')
            ->select('id', 'name', 'slug', 'location', 'latitude', 'longitude', 'thumbnail', 'description')
            ->get();

        return view('map.index', compact('destinations'));
    }

    public function api(Request $request)
    {
        $query = Destination::where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $destinations = $query->select('id', 'name', 'slug', 'location', 'latitude', 'longitude', 'thumbnail', 'description')
            ->get();

        return response()->json($destinations);
    }
}