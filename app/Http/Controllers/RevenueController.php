<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revenue;

class RevenueController extends Controller
{
    public function index()
    {
        $revenues = Revenue::with('route.source','route.destination')->paginate(10);
        return view('revenues.index', compact('revenues'));
    }
}
