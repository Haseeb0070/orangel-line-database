@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($schedule) ? 'Edit' : 'Add' }} Schedule</h1>

<form action="{{ isset($schedule) ? route('schedules.update', $schedule->schedule_id) : route('schedules.store') }}" method="POST">
    @csrf
    @if(isset($schedule))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Route</label>
        <select name="route_id" class="form-control" required>
            @foreach($routes as $route)
                <option value="{{ $route->route_id }}" {{ (isset($schedule) && $schedule->route_id==$route->route_id)?'selected':'' }}>
                    Route {{ $route->route_id }} ({{ $route->source->station_name ?? '' }} → {{ $route->destination->station_name ?? '' }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Departure Time</label>
        <input type="time" name="departure_time" value="{{ $schedule->departure_time ?? '' }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Arrival Time</label>
        <input type="time" name="arrival_time" value="{{ $schedule->arrival_time ?? '' }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Day of Week</label>
        <select name="day_of_week" class="form-control" required>
            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                <option value="{{ $day }}" {{ (isset($schedule) && $schedule->day_of_week==$day)?'selected':'' }}>{{ $day }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($schedule) ? 'Update' : 'Add' }}</button>
</form>
@endsection
