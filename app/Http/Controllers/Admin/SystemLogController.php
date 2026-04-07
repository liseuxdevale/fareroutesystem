<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;

class SystemLogController extends Controller
{
    public function index() {
        $logs          = SystemLog::with('user')->latest()->get();
        $routeUpdates  = $logs->where('type', 'Route Update')->count();
        $fareChanges   = $logs->where('type', 'Fare Change')->count();
        $resolved      = $logs->where('type', 'Report Resolved')->count();
        $systemAlerts  = $logs->where('type', 'System Alert')->count();
        return view('admin.logs.index', compact(
            'logs', 'routeUpdates', 'fareChanges', 'resolved', 'systemAlerts'
        ));
    }
}
