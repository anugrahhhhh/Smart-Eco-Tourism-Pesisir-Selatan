<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\ConservationActivity;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ConservationActivityController extends Controller
{
    public function index()
    {
        $stakeholder = Auth::user();
        $activities = ConservationActivity::where('stakeholder_id', $stakeholder->id)
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('stakeholder.conservation.index', compact('activities'));
    }

    public function create()
    {
        $destinations = Destination::all();
        $categories = ['wildlife', 'marine', 'forest', 'coastal', 'other'];
        return view('stakeholder.conservation.create', compact('destinations', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:wildlife,marine,forest,coastal,other',
            'start_date' => 'required|date_format:Y-m-d H:i',
            'end_date' => 'nullable|date_format:Y-m-d H:i',
            'volunteers_count' => 'nullable|integer|min:0',
            'results' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:planned,in_progress,completed',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('conservation-activities', 'public');
        }

        $validated['stakeholder_id'] = Auth::id();
        ConservationActivity::create($validated);

        return redirect()->route('stakeholder.conservation.index')->with('success', 'Activity created successfully');
    }

    public function show(ConservationActivity $activity)
    {
        $this->authorize('view', $activity);
        return view('stakeholder.conservation.show', compact('activity'));
    }

    public function edit(ConservationActivity $activity)
    {
        $this->authorize('update', $activity);
        $destinations = Destination::all();
        $categories = ['wildlife', 'marine', 'forest', 'coastal', 'other'];
        return view('stakeholder.conservation.edit', compact('activity', 'destinations', 'categories'));
    }

    public function update(Request $request, ConservationActivity $activity)
    {
        $this->authorize('update', $activity);

        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:wildlife,marine,forest,coastal,other',
            'start_date' => 'required|date_format:Y-m-d H:i',
            'end_date' => 'nullable|date_format:Y-m-d H:i',
            'volunteers_count' => 'nullable|integer|min:0',
            'results' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:planned,in_progress,completed',
        ]);

        if ($request->hasFile('image')) {
            if ($activity->image) {
                Storage::disk('public')->delete($activity->image);
            }
            $validated['image'] = $request->file('image')->store('conservation-activities', 'public');
        }

        $activity->update($validated);
        return redirect()->route('stakeholder.conservation.show', $activity)->with('success', 'Activity updated successfully');
    }

    public function destroy(ConservationActivity $activity)
    {
        $this->authorize('delete', $activity);
        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }
        $activity->delete();
        return redirect()->route('stakeholder.conservation.index')->with('success', 'Activity deleted successfully');
    }
}
