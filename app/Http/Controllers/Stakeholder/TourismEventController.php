<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\TourismEvent;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourismEventController extends Controller
{
    public function index()
    {
        $stakeholder = Auth::user();
        $events = TourismEvent::where('stakeholder_id', $stakeholder->id)
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('stakeholder.events.index', compact('events'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('stakeholder.events.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date_format:Y-m-d H:i',
            'end_date' => 'required|date_format:Y-m-d H:i|after:start_date',
            'location' => 'nullable|string|max:255',
            'expected_participants' => 'nullable|integer|min:1',
            'status' => 'required|in:planning,ongoing,completed,cancelled',
        ]);

        $validated['stakeholder_id'] = Auth::id();
        $validated['actual_participants'] = $validated['actual_participants'] ?? 0;
        
        TourismEvent::create($validated);

        return redirect()->route('stakeholder.events.index')->with('success', 'Event created successfully');
    }

    public function show(TourismEvent $event)
    {
        $this->authorize('view', $event);
        return view('stakeholder.events.show', compact('event'));
    }

    public function edit(TourismEvent $event)
    {
        $this->authorize('update', $event);
        $destinations = Destination::all();
        return view('stakeholder.events.edit', compact('event', 'destinations'));
    }

    public function update(Request $request, TourismEvent $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date_format:Y-m-d H:i',
            'end_date' => 'required|date_format:Y-m-d H:i|after:start_date',
            'location' => 'nullable|string|max:255',
            'expected_participants' => 'nullable|integer|min:1',
            'actual_participants' => 'nullable|integer|min:0',
            'outcomes' => 'nullable|string',
            'status' => 'required|in:planning,ongoing,completed,cancelled',
        ]);

        // Ensure actual_participants is not null if the DB expects an integer
        $validated['actual_participants'] = $validated['actual_participants'] ?? 0;

        $event->update($validated);
        return redirect()->route('stakeholder.events.show', $event)->with('success', 'Event updated successfully');
    }

    public function destroy(TourismEvent $event)
    {
        $this->authorize('delete', $event);
        $event->delete();
        return redirect()->route('stakeholder.events.index')->with('success', 'Event deleted successfully');
    }
}
