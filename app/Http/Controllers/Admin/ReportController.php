<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SystemLog;

class ReportController extends Controller
{
    public function index() {
        $reports  = Report::with('user')->latest()->get();
        $total    = $reports->count();
        $pending  = $reports->where('status', 'pending')->count();
        $resolved = $reports->where('status', 'resolved')->count();
        return view('admin.reports.index', compact('reports', 'total', 'pending', 'resolved'));
    }

    public function resolve(Report $report) {
        $report->update(['status' => 'resolved']);
        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Report Resolved',
            'action'  => "Marked Report #{$report->id} as resolved",
        ]);
        return back()->with('success', 'Report marked as resolved.');
    }

    public function reopen(Report $report) {
        $report->update(['status' => 'pending']);
        return back()->with('success', 'Report reopened.');
    }
}
