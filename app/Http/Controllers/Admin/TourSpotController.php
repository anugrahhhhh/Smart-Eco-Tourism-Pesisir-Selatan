<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourSpot;
use App\Models\VirtualTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TourSpotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(VirtualTour $virtualTour)
    {
        $spots = $virtualTour->tourSpots;
        return view('admin.tour-spots.index', compact('virtualTour', 'spots'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(VirtualTour $virtualTour)
    {
        $spots_count = $virtualTour->tourSpots()->count();
        return view('admin.tour-spots.create', compact('virtualTour', 'spots_count'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, VirtualTour $virtualTour)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'required|integer|min:0',
            'description' => 'required|string',
            'panorama_image' => 'required|image|max:5120', // Up to 5MB for panorama
            'position_x' => 'nullable|numeric',
            'position_y' => 'nullable|numeric',
            'position_z' => 'nullable|numeric',
            'hotspots' => 'nullable|array',
            'audio_guide' => 'nullable|string',
        ]);

        if ($request->hasFile('panorama_image')) {
            $validated['panorama_image'] = $request->file('panorama_image')->store('tour-spots', 'public');
        }

        $virtualTour->tourSpots()->create($validated);

        return redirect()->route('admin.virtual-tours.spots.index', $virtualTour)
            ->with('success', 'Tour spot created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(VirtualTour $virtualTour, TourSpot $spot)
    {
        return view('admin.tour-spots.show', compact('virtualTour', 'spot'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VirtualTour $virtualTour, TourSpot $spot)
    {
        return view('admin.tour-spots.edit', compact('virtualTour', 'spot'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VirtualTour $virtualTour, TourSpot $spot)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'required|integer|min:0',
            'description' => 'required|string',
            'panorama_image' => 'nullable|image|max:5120',
            'position_x' => 'nullable|numeric',
            'position_y' => 'nullable|numeric',
            'position_z' => 'nullable|numeric',
            'hotspots' => 'nullable|array',
            'audio_guide' => 'nullable|string',
        ]);

        if ($request->hasFile('panorama_image')) {
            if ($spot->panorama_image) {
                Storage::disk('public')->delete($spot->panorama_image);
            }
            $validated['panorama_image'] = $request->file('panorama_image')->store('tour-spots', 'public');
        }

        $spot->update($validated);

        return redirect()->route('admin.virtual-tours.spots.index', $virtualTour)
            ->with('success', 'Tour spot updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VirtualTour $virtualTour, TourSpot $spot)
    {
        if ($spot->panorama_image) {
            Storage::disk('public')->delete($spot->panorama_image);
        }
        
        $spot->delete();

        return redirect()->route('admin.virtual-tours.spots.index', $virtualTour)
            ->with('success', 'Tour spot deleted successfully');
    }
}
