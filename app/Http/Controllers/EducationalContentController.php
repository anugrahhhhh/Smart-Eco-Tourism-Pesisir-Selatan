<?php

namespace App\Http\Controllers;

use App\Models\EducationalContent;
use Illuminate\Http\Request;

class EducationalContentController extends Controller
{
    public function index(Request $request)
    {
        $query = EducationalContent::where('status', 'published')
            ->where('validation_status', 'approved');

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        $contents = $query->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('educational.index', compact('contents'));
    }

    public function show($slug)
    {
        $content = EducationalContent::where('slug', $slug)
            ->where('status', 'published')
            ->where('validation_status', 'approved')
            ->firstOrFail();
            
        $content->incrementViewCount();

        $relatedContents = EducationalContent::where('status', 'published')
            ->where('validation_status', 'approved')
            ->where('type', $content->type)
            ->where('id', '!=', $content->id)
            ->take(3)
            ->get();

        return view('educational.show', compact('content', 'relatedContents'));
    }

    public function recordEngagement(Request $request, $id)
    {
        $content = EducationalContent::findOrFail($id);
        
        $readingTime = $request->input('reading_time', 0); // in seconds
        $engaged = $request->input('engaged', false);
        
        $content->increment('total_reading_time', $readingTime);
        if ($engaged) {
            $content->increment('engagement_score');
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Engagement recorded successfully',
            'data' => [
                'total_reading_time' => $content->total_reading_time,
                'engagement_score' => $content->engagement_score
            ]
        ]);
    }
}