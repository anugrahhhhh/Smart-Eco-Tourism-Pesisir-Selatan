<?php

namespace App\Http\Controllers\Tourist;

use App\Http\Controllers\Controller;
use App\Models\EnvironmentalReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = EnvironmentalReport::where('status', '!=', 'rejected')
            ->with('destination', 'stakeholder')
            ->orderBy('reported_at', 'desc')
            ->paginate(12);

        return view('tourist.reports.index', compact('reports'));
    }

    public function show(EnvironmentalReport $environmentalReport)
    {
        if ($environmentalReport->status === 'rejected') {
            abort(404);
        }

        $environmentalReport->load('destination', 'stakeholder');

        return view('tourist.reports.show', compact('environmentalReport'));
    }
}
