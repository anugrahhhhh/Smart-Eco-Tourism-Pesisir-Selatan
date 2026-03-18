<?php

namespace App\Http\Controllers\Tourist;

use App\Http\Controllers\Controller;
use App\Models\TourismEvent;
use App\Models\EventParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = TourismEvent::where('status', '!=', 'cancelled')
            ->with('destination')
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('tourist.events.index', compact('events'));
    }

    public function show(TourismEvent $event)
    {
        if ($event->status === 'cancelled') {
            abort(404);
        }

        $event->load('destination');
        $isRegistered = false;
        $participantCount = 0;

        if (Auth::check()) {
            $isRegistered = EventParticipant::where('user_id', Auth::id())
                ->where('tourism_event_id', $event->id)
                ->exists();
        }

        $participantCount = EventParticipant::where('tourism_event_id', $event->id)->count();

        $isRegistrationOpen = $event->status !== 'cancelled' && 
                             now() < $event->start_date && 
                             (!$event->expected_participants || $participantCount < $event->expected_participants);

        return view('tourist.events.show', compact('event', 'isRegistered', 'participantCount', 'isRegistrationOpen'));
    }

    public function registerParticipant(TourismEvent $event, Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($event->status === 'cancelled') {
            return redirect()->back()->with('error', 'Event ini telah dibatalkan');
        }

        // Periksa apakah waktu pendaftaran masih dibuka (Check if registration is still open)
        if (now() > $event->end_date) {
            return redirect()->back()->with('error', 'Pendaftaran gagal. Waktu event telah berakhir');
        }

        if (now() > $event->start_date) {
            return redirect()->back()->with('error', 'Pendaftaran gagal. Event sudah dimulai');
        }

        // Periksa kapasitas event (Check capacity)
        $participantCount = EventParticipant::where('tourism_event_id', $event->id)->count();
        if ($event->expected_participants && $participantCount >= $event->expected_participants) {
            return redirect()->back()->with('error', 'Maaf, kuota peserta untuk event ini sudah penuh');
        }

        $existing = EventParticipant::where('user_id', Auth::id())
            ->where('tourism_event_id', $event->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah terdaftar untuk event ini');
        }

        EventParticipant::create([
            'user_id' => Auth::id(),
            'tourism_event_id' => $event->id,
            'status' => 'pending',
        ]);

        // Update actual participants count
        $event->increment('actual_participants');

        // Note: Email confirmation should be sent here
        // Mail::to(Auth::user()->email)->send(new EventRegistrationMail($event));

        return redirect()->back()->with('success', 'Anda berhasil terdaftar sebagai peserta event!');
    }
}
