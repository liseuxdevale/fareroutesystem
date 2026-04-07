<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\User;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRoutes  = Route::count();
        $totalUsers   = User::where('role', 'user')->count();
        $totalReports = Report::count();
        $pending      = Report::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalRoutes', 'totalUsers', 'totalReports', 'pending'
        ));
    }
}
