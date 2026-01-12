<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Train;

class TrainController extends Controller
{
    public function index()
    {
        $trains = Train::paginate(10);
        return view('train.index', compact('trains'));
    }

    public function create()
    {
        return view('train.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'train_number' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
        ]);

        Train::create($request->all());
        return redirect()->route('train.index')->with('success','Train added successfully.');
    }

    public function edit(Train $train)
    {
        return view('train.create', compact('train'));
    }

    public function update(Request $request, Train $train)
    {
        $request->validate([
            'train_number' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
        ]);

        $train->update($request->all());
        return redirect()->route('train.index')->with('success','Train updated successfully.');
    }

    public function destroy(Train $train)
    {
        $train->delete();
        return redirect()->route('train.index')->with('success','Train deleted successfully.');
    }
}
