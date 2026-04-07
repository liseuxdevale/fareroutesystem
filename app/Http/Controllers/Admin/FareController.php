<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fare;
use App\Models\Route;
use App\Models\SystemLog;
use Illuminate\Http\Request;

class FareController extends Controller
{
    public function index() {
        $routes = Route::with('fare')->get();
        return view('admin.fares.index', compact('routes'));
    }

    public function update(Request $request, Route $route) {
        $request->validate([
            'base_fare'      => 'required|numeric|min:0',
            'peak_surcharge' => 'required|numeric|min:0',
            'weekend_rate'   => 'required|numeric|min:0',
        ]);

        $old = $route->fare->base_fare ?? 0;

        $route->fare()->updateOrCreate(
            ['route_id' => $route->id],
            $request->only('base_fare', 'peak_surcharge', 'weekend_rate')
        );

        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Fare Change',
            'action'  => "Updated base fare for Route {$route->route_id} from \${$old} to \${$request->base_fare}",
        ]);

        return back()->with('success', 'Fare updated.');
    }
}
