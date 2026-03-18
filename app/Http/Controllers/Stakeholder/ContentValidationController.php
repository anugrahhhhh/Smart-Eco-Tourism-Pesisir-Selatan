<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\EducationalContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentValidationController extends Controller
{
    public function index()
    {
        $contents = EducationalContent::where('validation_status', 'pending')
            ->with('submittedBy', 'destination')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'pending' => EducationalContent::where('validation_status', 'pending')->count(),
            'approved' => EducationalContent::where('validation_status', 'approved')->count(),
            'rejected' => EducationalContent::where('validation_status', 'rejected')->count(),
        ];

        return view('stakeholder.validation.index', compact('contents', 'stats'));
    }

    public function show(EducationalContent $content)
    {
        return view('stakeholder.validation.show', compact('content'));
    }

    public function approve(Request $request, EducationalContent $content)
    {
        $validated = $request->validate([
            'validation_notes' => 'nullable|string|max:500',
        ]);

        $content->update([
            'validation_status' => 'approved',
            'validated_by_id' => Auth::id(),
            'validated_at' => now(),
            'validation_notes' => $validated['validation_notes'] ?? null,
        ]);

        return redirect()->route('stakeholder.validation.index')->with('success', 'Content approved');
    }

    public function reject(Request $request, EducationalContent $content)
    {
        $validated = $request->validate([
            'validation_notes' => 'required|string|max:500',
        ]);

        $content->update([
            'validation_status' => 'rejected',
            'validated_by_id' => Auth::id(),
            'validated_at' => now(),
            'validation_notes' => $validated['validation_notes'],
        ]);

        return redirect()->route('stakeholder.validation.index')->with('success', 'Content rejected');
    }

    public function history()
    {
        $contents = EducationalContent::whereIn('validation_status', ['approved', 'rejected'])
            ->with('submittedBy', 'validatedBy', 'destination')
            ->orderBy('validated_at', 'desc')
            ->paginate(10);

        return view('stakeholder.validation.history', compact('contents'));
    }
}
