<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Route;

class FareController extends Controller
{
    public function index() {
        $routes = Route::with('fare')->where('status', 'active')->get();
        return view('user.fares.index', compact('routes'));
    }

    public function show($id) {
        $route  = Route::with(['fare', 'stops'])->findOrFail($id);
        $routes = Route::with('fare')->where('status', 'active')->get();
        return view('user.fares.show', compact('route', 'routes'));
    }
}
