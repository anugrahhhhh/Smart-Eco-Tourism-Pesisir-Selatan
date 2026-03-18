<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\User;
use App\Models\VirtualTour;
use App\Models\EducationalContent;
use App\Models\EnvironmentalReport;
use App\Models\TourismEvent;
use App\Models\ConservationActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('status', 'active')
            ->orderBy('view_count', 'desc')
            ->take(6)
            ->get();
            
        $virtualTours = VirtualTour::where('status', 'active')
            ->with('destination')
            ->orderBy('completion_count', 'desc')
            ->take(4)
            ->get();
            
        $educationalContents = EducationalContent::where('status', 'published')
            ->where('validation_status', 'approved')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $recentReports = EnvironmentalReport::where('status', '!=', 'rejected')
            ->with('destination')
            ->orderBy('reported_at', 'desc')
            ->take(3)
            ->get();

        return view('home', compact('destinations', 'virtualTours', 'educationalContents', 'recentReports'));
    }

    public function dashboard()
    {
        $user = Auth::guard('web')->user();
        if (!$user) return redirect()->route('login');
        
        $completedTours = $user->completedTours()->count();
        
        $bookmarkedDestinations = Destination::where('status', 'active')
            ->orderBy('view_count', 'desc')
            ->take(3)
            ->get();

        $upcomingTours = VirtualTour::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('user.dashboard', compact(
            'user', 
            'completedTours', 
            'bookmarkedDestinations', 
            'upcomingTours'
        ));
    }

    public function profile()
    {
        $user = Auth::guard('web')->user() ?? new User();
        assert($user instanceof User);
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user() ?? new User();
        assert($user instanceof User);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:1024'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? $user->phone;
        $user->address = $validated['address'] ?? $user->address;
        $user->bio = $validated['bio'] ?? $user->bio;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully!');
    }
}