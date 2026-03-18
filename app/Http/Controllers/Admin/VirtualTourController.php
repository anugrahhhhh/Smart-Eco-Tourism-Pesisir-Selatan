<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VirtualTour;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VirtualTourController extends Controller
{
    public function index()
    {
        // Variabel ini $tours, harus sama dengan yang dipanggil di View
        $tours = VirtualTour::with('destination')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.virtual-tours.index', compact('tours'));
    }

    public function create()
    {
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.virtual-tours.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'duration' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,moderate,hard',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('virtual-tours', 'public');
        }

        VirtualTour::create($validated);

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', 'Virtual tour created successfully');
    }

    public function edit($id)
    {
        $virtualTour = VirtualTour::findOrFail($id);
        $destinations = Destination::where('status', 'active')->get();
        return view('admin.virtual-tours.edit', compact('virtualTour', 'destinations'));
    }

    public function update(Request $request, $id)
    {
        $virtualTour = VirtualTour::findOrFail($id);
        
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'duration' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,moderate,hard',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('thumbnail')) {
            if ($virtualTour->thumbnail) {
                Storage::disk('public')->delete($virtualTour->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('virtual-tours', 'public');
        }

        $virtualTour->update($validated);

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', 'Virtual tour updated successfully');
    }

    public function destroy($id)
    {
        $virtualTour = VirtualTour::findOrFail($id);
        
        if ($virtualTour->thumbnail) {
            Storage::disk('public')->delete($virtualTour->thumbnail);
        }
        
        $virtualTour->delete();

        return redirect()->route('admin.virtual-tours.index')
            ->with('success', 'Virtual tour deleted successfully');
    }
}