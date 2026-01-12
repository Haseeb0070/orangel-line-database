@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Orange Line Dashboard</h1>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Passengers</h5>
                    <p class="card-text display-4">{{ $totalPassengers }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Tickets Issued</h5>
                    <p class="card-text display-4">{{ $totalTickets }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <p class="card-text display-4">Rs.{{ $totalRevenue }}</p>
                </div>
            </div>
        </div>
    </div>

    <h3>Upcoming Schedules</h3>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Route</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Day</th>
            </tr>
        </thead>
        <tbody>
            @foreach($upcomingSchedules as $schedule)
            <tr>
                <td>{{ $schedule->route->source->station_name ?? '' }} → {{ $schedule->route->destination->station_name ?? '' }}</td>
                <td>{{ $schedule->departure_time }}</td>
                <td>{{ $schedule->arrival_time }}</td>
                <td>{{ $schedule->day_of_week }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
