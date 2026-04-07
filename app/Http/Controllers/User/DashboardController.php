<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Route;

class DashboardController extends Controller
{
    public function index()
    {
        $recentRoutes = Route::with('fare')
                             ->where('status', 'active')
                             ->latest()
                             ->take(3)
                             ->get();

        return view('user.dashboard', compact('recentRoutes'));
    }
}
