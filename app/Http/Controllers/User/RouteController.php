<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function find() {
        return view('user.routes.find');
    }

    public function search(Request $request) {
        $request->validate([
            'start'       => 'required|string',
            'destination' => 'required|string',
        ]);

        $routes = Route::with(['stops', 'fare'])
            ->where('status', 'active')
            ->where(function($q) use ($request) {
                $q->where('start_location', 'like', '%'.$request->start.'%')
                  ->orWhereHas('stops', function($q2) use ($request) {
                      $q2->where('name', 'like', '%'.$request->start.'%');
                  });
            })->get();

        return view('user.routes.results', compact('routes', 'request'));
    }

    public function map() {
        $routes = Route::with('stops')->where('status', 'active')->get();
        return view('user.routes.map', compact('routes'));
    }
}
