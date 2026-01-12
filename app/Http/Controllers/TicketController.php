<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Passenger;
use App\Models\Route;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('passenger','route.source','route.destination')->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $passengers = Passenger::all();
        $routes = Route::with('source','destination')->get();
        return view('tickets.create', compact('passengers','routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'passenger_id' => 'required|exists:passengers,passenger_id',
            'route_id' => 'required|exists:routes,route_id',
            'date_of_travel' => 'required|date',
            'fare_amount' => 'required|numeric|min:0',
        ]);

        Ticket::create($request->all());
        return redirect()->route('tickets.index')->with('success','Ticket issued successfully.');
    }

    public function edit(Ticket $ticket)
    {
        $passengers = Passenger::all();
        $routes = Route::with('source','destination')->get();
        return view('tickets.create', compact('ticket','passengers','routes'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'passenger_id' => 'required|exists:passengers,passenger_id',
            'route_id' => 'required|exists:routes,route_id',
            'date_of_travel' => 'required|date',
            'fare_amount' => 'required|numeric|min:0',
        ]);

        $ticket->update($request->all());
        return redirect()->route('tickets.index')->with('success','Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success','Ticket deleted successfully.');
    }
}
