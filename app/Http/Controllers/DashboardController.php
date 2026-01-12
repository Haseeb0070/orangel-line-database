<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Passenger;
use App\Models\Ticket;
use App\Models\Revenue;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        // Total passengers
        $totalPassengers = Passenger::count();

        // Total tickets issued
        $totalTickets = Ticket::count();

        // Total revenue
        $totalRevenue = Revenue::sum('total_amount');

        // Upcoming schedules (next 5)
        $upcomingSchedules = Schedule::with('route.source','route.destination')
                                    ->orderBy('departure_time','asc')
                                    ->take(5)
                                    ->get();

        return view('dashboard', compact(
            'totalPassengers',
            'totalTickets',
            'totalRevenue',
            'upcomingSchedules'
        ));
    }
}
