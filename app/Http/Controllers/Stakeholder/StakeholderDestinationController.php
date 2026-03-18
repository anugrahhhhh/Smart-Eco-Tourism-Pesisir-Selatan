<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class StakeholderDestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('stakeholder_id', Auth::id())->paginate(10);
        return view('stakeholder.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('stakeholder.destinations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:destinations',
            'description' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['thumbnail'] = $request->file('image')->store('destinations', 'public');
        }

        $validated['stakeholder_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['name']);
        Destination::create($validated);

        return redirect()->route('stakeholder.destinations.index')->with('success', 'Destination created successfully');
    }

    public function show(Destination $destination)
    {
        if ($destination->stakeholder_id !== Auth::id()) {
            abort(403);
        }
        return view('stakeholder.destinations.show', compact('destination'));
    }

    public function edit(Destination $destination)
    {
        if ($destination->stakeholder_id !== Auth::id()) {
            abort(403);
        }
        return view('stakeholder.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        if ($destination->stakeholder_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:destinations,name,' . $destination->id,
            'description' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            if ($destination->thumbnail) {
                Storage::disk('public')->delete($destination->thumbnail);
            }
            $validated['thumbnail'] = $request->file('image')->store('destinations', 'public');
        }

        $validated['slug'] = Str::slug($validated['name']);
        $destination->update($validated);

        return redirect()->route('stakeholder.destinations.show', $destination)->with('success', 'Destination updated successfully');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->stakeholder_id !== Auth::id()) {
            abort(403);
        }

        if ($destination->thumbnail) {
            Storage::disk('public')->delete($destination->thumbnail);
        }
        $destination->delete();
        return redirect()->route('stakeholder.destinations.index')->with('success', 'Destination deleted successfully');
    }
}
