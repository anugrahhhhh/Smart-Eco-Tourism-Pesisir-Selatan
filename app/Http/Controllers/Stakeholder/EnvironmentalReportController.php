<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\EnvironmentalReport;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EnvironmentalReportController extends Controller
{
    public function index()
    {
        $stakeholder = Auth::user();
        $reports = EnvironmentalReport::where('stakeholder_id', $stakeholder->id)
            ->with('destination')
            ->orderBy('reported_at', 'desc')
            ->paginate(10);

        return view('stakeholder.environmental.index', compact('reports'));
    }

    public function create()
    {
        $destinations = Destination::all();
        $reportTypes = ['damage', 'trash', 'pollution', 'wildlife', 'visitor_hotspot', 'other'];
        $severities = ['low', 'medium', 'high', 'critical'];
        return view('stakeholder.environmental.create', compact('destinations', 'reportTypes', 'severities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'report_type' => 'required|in:damage,trash,pollution,wildlife,visitor_hotspot,other',
            'description' => 'required|string',
            'impact' => 'nullable|string',
            'severity' => 'required|in:low,medium,high,critical',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('environmental-reports', 'public');
        }

        $validated['stakeholder_id'] = Auth::id();
        $validated['status'] = 'reported';
        EnvironmentalReport::create($validated);

        return redirect()->route('stakeholder.environmental.index')->with('success', 'Report submitted successfully');
    }

    public function show(EnvironmentalReport $report)
    {
        $this->authorize('view', $report);
        return view('stakeholder.environmental.show', compact('report'));
    }

    public function edit(EnvironmentalReport $report)
    {
        $this->authorize('update', $report);
        $destinations = Destination::all();
        $reportTypes = ['damage', 'trash', 'pollution', 'wildlife', 'visitor_hotspot', 'other'];
        $severities = ['low', 'medium', 'high', 'critical'];
        return view('stakeholder.environmental.edit', compact('report', 'destinations', 'reportTypes', 'severities'));
    }

    public function update(Request $request, EnvironmentalReport $report)
    {
        $this->authorize('update', $report);

        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'report_type' => 'required|in:damage,trash,pollution,wildlife,visitor_hotspot,other',
            'description' => 'required|string',
            'impact' => 'nullable|string',
            'severity' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:reported,investigating,resolved',
            'action_taken' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($report->image) {
                Storage::disk('public')->delete($report->image);
            }
            $validated['image'] = $request->file('image')->store('environmental-reports', 'public');
        }

        if ($request->input('status') === 'resolved' && !$report->resolved_at) {
            $validated['resolved_at'] = now();
        }

        $report->update($validated);
        return redirect()->route('stakeholder.environmental.show', $report)->with('success', 'Report updated successfully');
    }

    public function destroy(EnvironmentalReport $report)
    {
        $this->authorize('delete', $report);
        if ($report->image) {
            Storage::disk('public')->delete($report->image);
        }
        $report->delete();
        return redirect()->route('stakeholder.environmental.index')->with('success', 'Report deleted successfully');
    }
}
