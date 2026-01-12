<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Route;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('route.source','route.destination')->paginate(10);
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $routes = Route::with('source','destination')->get();
        return view('schedules.create', compact('routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,route_id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'day_of_week' => 'required|string',
        ]);

        Schedule::create($request->all());
        return redirect()->route('schedules.index')->with('success','Schedule added successfully.');
    }

    public function edit(Schedule $schedule)
    {
        $routes = Route::with('source','destination')->get();
        return view('schedules.create', compact('schedule','routes'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,route_id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'day_of_week' => 'required|string',
        ]);

        $schedule->update($request->all());
        return redirect()->route('schedules.index')->with('success','Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success','Schedule deleted successfully.');
    }
}
