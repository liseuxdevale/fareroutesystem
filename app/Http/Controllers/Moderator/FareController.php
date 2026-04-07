<?php
namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\{Route, SystemLog};
use Illuminate\Http\Request;

class FareController extends Controller
{
    public function index() {
        $routes = Route::with('fare')->get();
        return view('moderator.fares.index', compact('routes'));
    }

    public function update(Request $request, Route $route) {
        $request->validate([
            'base_fare'      => 'required|numeric|min:0',
            'peak_surcharge' => 'required|numeric|min:0',
            'weekend_rate'   => 'required|numeric|min:0',
        ]);

        $route->fare()->updateOrCreate(
            ['route_id' => $route->id],
            $request->only('base_fare', 'peak_surcharge', 'weekend_rate')
        );

        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Fare Change',
            'action'  => "Moderator regulated fare for Route {$route->route_id}",
        ]);

        return back()->with('success', 'Fare regulated successfully.');
    }
}
