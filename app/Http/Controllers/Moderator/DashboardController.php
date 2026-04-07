<?php
namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SystemLog;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingReports   = Report::where('status', 'pending')->count();

        $resolvedThisWeek = Report::where('status', 'resolved')
                                  ->whereBetween('updated_at', [
                                      now()->startOfWeek(),
                                      now()->endOfWeek()
                                  ])->count();

        $fareAdjustments  = SystemLog::where('type', 'Fare Change')
                                     ->whereMonth('created_at', now()->month)
                                     ->count();

        return view('moderator.dashboard', compact(
            'pendingReports',
            'resolvedThisWeek',
            'fareAdjustments'
        ));
    }
}
