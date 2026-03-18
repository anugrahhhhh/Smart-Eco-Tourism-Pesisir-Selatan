<?php

namespace App\Http\Controllers\Tourist;

use App\Http\Controllers\Controller;
use App\Models\ConservationActivity;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = ConservationActivity::where('status', '!=', 'cancelled')
            ->with('destination')
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('tourist.activities.index', compact('activities'));
    }

    public function show(ConservationActivity $activity)
    {
        $activity->load('destination');
        $isRegistered = false;

        if (Auth::check()) {
            $isRegistered = Volunteer::where('user_id', Auth::id())
                ->where('conservation_activity_id', $activity->id)
                ->exists();
        }

        $volunteerCount = Volunteer::where('conservation_activity_id', $activity->id)->count();

        $isRegistrationOpen = $activity->status !== 'cancelled' && 
                             now() < $activity->start_date && 
                             (!$activity->max_volunteers || $activity->volunteers_count < $activity->max_volunteers);

        return view('tourist.activities.show', compact('activity', 'isRegistered', 'volunteerCount', 'isRegistrationOpen'));
    }

    public function registerVolunteer(ConservationActivity $activity, Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($activity->status === 'cancelled') {
            return redirect()->back()->with('error', 'Aktivitas ini telah dibatalkan');
        }

        // Periksa apakah waktu pendaftaran masih dibuka (Check if registration is still open)
        if (now() > $activity->end_date) {
            return redirect()->back()->with('error', 'Pendaftaran gagal. Waktu aktivitas telah berakhir');
        }

        if (now() > $activity->start_date) {
            return redirect()->back()->with('error', 'Pendaftaran gagal. Aktivitas sudah dimulai');
        }

        // Check if capacity is reached (Check volunteer slots)
        if ($activity->max_volunteers && $activity->volunteers_count >= $activity->max_volunteers) {
            return redirect()->back()->with('error', 'Maaf, kuota relawan untuk aktivitas ini sudah penuh');
        }

        $validated = $request->validate([
            'motivation' => 'nullable|string|max:500',
            'skills' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',
        ]);

        $existing = Volunteer::where('user_id', Auth::id())
            ->where('conservation_activity_id', $activity->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah mendaftar untuk aktivitas ini');
        }

        Volunteer::create([
            'user_id' => Auth::id(),
            'conservation_activity_id' => $activity->id,
            'motivation' => $validated['motivation'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'status' => 'pending',
        ]);

        // Update volunteers count (Update slot count)
        $activity->increment('volunteers_count');

        // Note: Email confirmation should be sent here
        // Mail::to(Auth::user()->email)->send(new VolunteerConfirmationMail($activity));

        return redirect()->back()->with('success', 'Terima kasih telah mendaftar sebagai relawan!');
    }
}
