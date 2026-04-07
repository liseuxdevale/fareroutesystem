<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Route, Report};

class AnalyticsController extends Controller
{
    public function index() {
        $routes  = Route::with('fare')->get();
        $reports = Report::all();
        return view('admin.analytics.index', compact('routes', 'reports'));
    }
}
