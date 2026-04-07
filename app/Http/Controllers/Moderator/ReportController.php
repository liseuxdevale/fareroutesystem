<?php
namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Report;

class ReportController extends Controller
{
    public function index() {
        $reports  = Report::with('user')->latest()->get();
        $total    = $reports->count();
        $pending  = $reports->where('status', 'pending')->count();
        $approved = $reports->where('status', 'approved')->count();
        $flagged  = $reports->where('status', 'flagged')->count();
        return view('moderator.reports.index', compact(
            'reports', 'total', 'pending', 'approved', 'flagged'
        ));
    }

    public function approve(Report $report) {
        $report->update(['status' => 'approved']);
        return back()->with('success', 'Report approved.');
    }

    public function flag(Report $report) {
        $report->update(['status' => 'flagged']);
        return back()->with('success', 'Report flagged.');
    }
}
