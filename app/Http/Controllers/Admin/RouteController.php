<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\SystemLog;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index() {
        $routes = Route::with('fare')->get();
        return view('admin.routes.index', compact('routes'));
    }

    public function store(Request $request) {
        $request->validate([
            'route_id'        => 'required|unique:routes,route_id',
            'start_location'  => 'required',
            'end_location'    => 'required',
            'number_of_stops' => 'required|integer',
            'type'            => 'required',
        ]);

        $route = Route::create($request->all());

        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Route Update',
            'action'  => "Created new Route {$route->route_id} - {$route->start_location} to {$route->end_location}",
        ]);

        return back()->with('success', 'Route added successfully.');
    }

    public function update(Request $request, Route $route) {
        $route->update($request->all());

        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Route Update',
            'action'  => "Updated Route {$route->route_id}",
        ]);

        return back()->with('success', 'Route updated successfully.');
    }

    public function destroy(Route $route) {
        SystemLog::create([
            'user_id' => auth()->id(),
            'type'    => 'Route Update',
            'action'  => "Deleted Route {$route->route_id}",
        ]);
        $route->delete();
        return back()->with('success', 'Route deleted.');
    }
}
