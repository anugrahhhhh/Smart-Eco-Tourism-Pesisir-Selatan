<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\TourismEvent;
use App\Models\ConservationActivity;
use App\Models\EnvironmentalReport;
use App\Models\VirtualTour;
use App\Models\EducationalContent;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stakeholder = Auth::user();

        $stats = [
            'tourism_events' => TourismEvent::where('stakeholder_id', $stakeholder->id)->count(),
            'conservation_activities' => ConservationActivity::where('stakeholder_id', $stakeholder->id)->count(),
            'environmental_reports' => EnvironmentalReport::where('stakeholder_id', $stakeholder->id)->count(),
            'content_pending_validation' => EducationalContent::where('validation_status', 'pending')->count(),
            'total_participants' => TourismEvent::where('stakeholder_id', $stakeholder->id)->sum('actual_participants'),
            'volunteers_count' => ConservationActivity::where('stakeholder_id', $stakeholder->id)->sum('volunteers_count'),
        ];

        // Hitung KPI (KPI Calculation)
        $totalExpected = TourismEvent::where('stakeholder_id', $stakeholder->id)->sum('expected_participants');
        $participationRate = $totalExpected > 0 ? ($stats['total_participants'] / $totalExpected) * 100 : 0;
        
        $resolvedReports = EnvironmentalReport::where('stakeholder_id', $stakeholder->id)->where('status', 'resolved')->count();
        $resolutionRate = $stats['environmental_reports'] > 0 ? ($resolvedReports / $stats['environmental_reports']) * 100 : 0;
        
        $kpi = [
            'participation_rate' => round($participationRate, 2),
            'resolution_rate' => round($resolutionRate, 2),
            'engagement_score' => $stats['total_participants'] + ($stats['volunteers_count'] * 2), // Weight volunteers more
        ];

        $recentEvents = TourismEvent::where('stakeholder_id', $stakeholder->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentActivities = ConservationActivity::where('stakeholder_id', $stakeholder->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $criticalReports = EnvironmentalReport::where('stakeholder_id', $stakeholder->id)
            ->where('severity', '!=', 'low')
            ->where('status', '!=', 'resolved')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $tourPerformance = VirtualTour::with('destination')
            ->orderBy('completion_count', 'desc')
            ->take(5)
            ->get();

        return view('stakeholder.dashboard', compact(
            'stats',
            'kpi',
            'recentEvents',
            'recentActivities',
            'criticalReports',
            'tourPerformance'
        ));
    }

    public function exportEvents(Request $request)
    {
        $stakeholder = Auth::user();
        $query = TourismEvent::where('stakeholder_id', $stakeholder->id)
            ->with('destination', 'participants');

        // Apply filters
        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->orderBy('created_at', 'desc')->get();

        $filename = 'Tourism_Events_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $csv = fopen('php://memory', 'w');
        fputcsv($csv, ['#', 'Title', 'Destination', 'Start Date', 'End Date', 'Location', 'Expected Participants', 'Actual Participants', 'Status', 'Created Date']);

        $num = 1;
        foreach ($events as $event) {
            fputcsv($csv, [
                $num++,
                $event->title,
                $event->destination?->name ?? '-',
                $event->start_date->format('Y-m-d H:i'),
                $event->end_date->format('Y-m-d H:i'),
                $event->location ?? '-',
                $event->expected_participants ?? '-',
                $event->participants->count(),
                ucfirst($event->status),
                $event->created_at->format('Y-m-d H:i'),
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, $headers);
    }

    public function exportActivities(Request $request)
    {
        $stakeholder = Auth::user();
        $query = ConservationActivity::where('stakeholder_id', $stakeholder->id)
            ->with('destination', 'volunteers');

        // Apply filters
        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $activities = $query->orderBy('created_at', 'desc')->get();

        $filename = 'Conservation_Activities_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $csv = fopen('php://memory', 'w');
        fputcsv($csv, ['#', 'Title', 'Destination', 'Category', 'Start Date', 'End Date', 'Volunteers', 'Status', 'Created Date']);

        $num = 1;
        foreach ($activities as $activity) {
            fputcsv($csv, [
                $num++,
                $activity->title,
                $activity->destination?->name ?? '-',
                ucfirst($activity->category),
                $activity->start_date->format('Y-m-d H:i'),
                $activity->end_date ? $activity->end_date->format('Y-m-d H:i') : '-',
                $activity->volunteers->count(),
                ucfirst(str_replace('_', ' ', $activity->status)),
                $activity->created_at->format('Y-m-d H:i'),
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, $headers);
    }

    public function exportReports(Request $request)
    {
        $stakeholder = Auth::user();
        $query = EnvironmentalReport::where('stakeholder_id', $stakeholder->id)
            ->with('destination');

        // Apply filters
        if ($request->filled('type')) {
            $query->where('report_type', $request->type);
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        $filename = 'Environmental_Reports_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $csv = fopen('php://memory', 'w');
        fputcsv($csv, ['#', 'Title', 'Destination', 'Type', 'Severity', 'Status', 'Impact', 'Reported Date']);

        $num = 1;
        foreach ($reports as $report) {
            fputcsv($csv, [
                $num++,
                $report->report_type,
                $report->destination?->name ?? '-',
                ucfirst($report->report_type),
                ucfirst($report->severity),
                ucfirst($report->status),
                $report->impact ?? '-',
                $report->created_at->format('Y-m-d H:i'),
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, $headers);
    }
}
