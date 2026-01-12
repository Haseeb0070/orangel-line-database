@extends('layouts.app')

@section('content')
<h1 class="mb-4">Schedules</h1>

<a href="{{ route('schedules.create') }}" class="btn btn-primary mb-3">Add Schedule</a>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Route</th>
            <th>Departure Time</th>
            <th>Arrival Time</th>
            <th>Day</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($schedules as $schedule)
        <tr>
            <td>{{ $schedule->schedule_id }}</td>
            <td>{{ $schedule->route->route_id ?? '' }}</td>
            <td>{{ $schedule->departure_time }}</td>
            <td>{{ $schedule->arrival_time }}</td>
            <td>{{ $schedule->day_of_week }}</td>
            <td>
                <a href="{{ route('schedules.edit', $schedule->schedule_id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('schedules.destroy', $schedule->schedule_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $schedules->links() }}
@endsection
