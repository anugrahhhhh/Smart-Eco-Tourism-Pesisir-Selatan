<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\VirtualTour;
use App\Models\EducationalContent;
use App\Models\User;
use App\Models\TourismEvent;
use App\Models\ConservationActivity;
use App\Models\EnvironmentalReport;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'destinations' => Destination::count(),
            'virtual_tours' => VirtualTour::count(),
            'educational_contents' => EducationalContent::count(),
            'users' => User::count(),
            'admins' => User::whereJsonContains('roles', 'admin')->count(),
            'tourists' => User::whereJsonContains('roles', 'tourist')->count(),
            'stakeholders' => User::whereJsonContains('roles', 'stakeholder')->count(),
            'events' => TourismEvent::count(),
            'activities' => ConservationActivity::count(),
            'reports' => EnvironmentalReport::count(),
            'pending_validation' => EducationalContent::where('validation_status', 'pending')->count(),
        ];

        // Activity metrics
        $activityStats = [
            'total_participants' => TourismEvent::sum('actual_participants'),
            'total_volunteers' => ConservationActivity::sum('volunteers_count'),
            'resolved_reports' => EnvironmentalReport::where('status', 'resolved')->count(),
        ];

        $recentDestinations = Destination::orderBy('created_at', 'desc')->take(5)->get();
        $popularTours = VirtualTour::orderBy('completion_count', 'desc')->take(5)->get();
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'activityStats', 'recentDestinations', 'popularTours', 'recentUsers'));
    }
}