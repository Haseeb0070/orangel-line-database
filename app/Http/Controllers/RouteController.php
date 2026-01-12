<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Train;
use App\Models\Station;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with('train','source','destination')->paginate(10);
        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        $trains = Train::all();
        $stations = Station::all();
        return view('routes.create', compact('trains','stations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,train_id',
            'source_station' => 'required|exists:stations,station_id',
            'destination_station' => 'required|exists:stations,station_id|different:source_station',
            'total_distance' => 'required|numeric|min:0',
        ]);

        Route::create($request->all());
        return redirect()->route('routes.index')->with('success','Route added successfully.');
    }

    public function edit(Route $route)
    {
        $trains = Train::all();
        $stations = Station::all();
        return view('routes.create', compact('route','trains','stations'));
    }

    public function update(Request $request, Route $route)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,train_id',
            'source_station' => 'required|exists:stations,station_id',
            'destination_station' => 'required|exists:stations,station_id|different:source_station',
            'total_distance' => 'required|numeric|min:0',
        ]);

        $route->update($request->all());
        return redirect()->route('routes.index')->with('success','Route updated successfully.');
    }

    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->route('routes.index')->with('success','Route deleted successfully.');
    }
}
