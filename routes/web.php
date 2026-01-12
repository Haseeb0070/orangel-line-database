<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StationController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\TrainController;


// use App\Http\Controllers\StationsController;
// use App\Http\Controllers\RoutesController;
// use App\Http\Controllers\SchedulesController;
// use App\Http\Controllers\TicketsController;
// use App\Http\Controllers\RevenueController;
// use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\PassengersController;
// use App\Http\Controllers\TrainsController;



Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('passengers', PassengerController::class);
Route::resource('trains', TrainController::class);
Route::resource('stations', StationController::class);
Route::resource('routes', RouteController::class);
Route::resource('schedules', ScheduleController::class);
Route::resource('tickets', TicketController::class);
Route::resource('revenues', RevenueController::class);
