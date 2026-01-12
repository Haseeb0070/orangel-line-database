<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Passenger;

class PassengerController extends Controller
{
    public function index()
    {
        $passengers = Passenger::paginate(10);
        return view('passengers.index', compact('passengers'));
    }

    public function create()
    {
        return view('passengers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:0',
            'gender' => 'required|string|max:20',
        ]);

        Passenger::create($request->all());
        return redirect()->route('passengers.index')->with('success','Passenger added successfully.');
    }

    public function edit(Passenger $passenger)
    {
        return view('passengers.create', compact('passenger'));
    }

    public function update(Request $request, Passenger $passenger)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:0',
            'gender' => 'required|string|max:20',
        ]);

        $passenger->update($request->all());
        return redirect()->route('passengers.index')->with('success','Passenger updated successfully.');
    }

    public function destroy(Passenger $passenger)
    {
        $passenger->delete();
        return redirect()->route('passengers.index')->with('success','Passenger deleted successfully.');
    }
}
