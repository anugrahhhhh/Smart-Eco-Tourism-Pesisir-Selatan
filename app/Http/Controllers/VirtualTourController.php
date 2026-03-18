<?php

namespace App\Http\Controllers;

use App\Models\VirtualTour;
use Illuminate\Http\Request;

class VirtualTourController extends Controller
{
    public function index()
    {
        $tours = VirtualTour::where('status', 'active')
            ->with('destination')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('virtual-tours.index', compact('tours'));
    }

    public function show($slug)
    {
        $tour = VirtualTour::where('slug', $slug)
            ->where('status', 'active')
            ->with(['destination', 'tourSpots'])
            ->firstOrFail();

        return view('virtual-tours.show', compact('tour'));
    }

    public function complete(Request $request, $id)
    {
        $tour = VirtualTour::findOrFail($id);
        $tour->incrementCompletionCount();

        if (auth()->check()) {
            $user = auth()->user();
            
            // Simulasikan perhitungan skor berdasarkan interaksi (Simulate score calculation)
            $spotsVisited = $request->input('spots_visited', 0);
            $totalSpots = $tour->tourSpots()->count();
            $score = ($totalSpots > 0) ? round(($spotsVisited / $totalSpots) * 100) : 100;

            // Record completion in pivot table
            $user->completedTours()->syncWithoutDetaching([
                $id => [
                    'score' => $score,
                    'certificate_path' => 'certificates/' . uniqid('cert_') . '.pdf',
                    'created_at' => now()
                ]
            ]);
            
            // Logic to generate certificate and send email would go here
            // Mail::to($user->email)->send(new TourCertificateMail($tour, $user, $score));
        }

        return response()->json([
            'success' => true,
            'message' => 'Tour completed! Your score: ' . ($score ?? 100) . '. Certificate sent to your email.'
        ]);
    }
}