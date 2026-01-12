@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($route) ? 'Edit' : 'Add' }} Route</h1>

<form action="{{ isset($route) ? route('routes.update', $route->route_id) : route('routes.store') }}" method="POST">
    @csrf
    @if(isset($route))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Train</label>
        <select name="train_id" class="form-control" required>
            @foreach($trains as $train)
                <option value="{{ $train->train_id }}" {{ (isset($route) && $route->train_id==$train->train_id)?'selected':'' }}>
                    {{ $train->train_number }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Source Station</label>
        <select name="source_station" class="form-control" required>
            @foreach($stations as $station)
                <option value="{{ $station->station_id }}" {{ (isset($route) && $route->source_station==$station->station_id)?'selected':'' }}>
                    {{ $station->station_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Destination Station</label>
        <select name="destination_station" class="form-control" required>
            @foreach($stations as $station)
                <option value="{{ $station->station_id }}" {{ (isset($route) && $route->destination_station==$station->station_id)?'selected':'' }}>
                    {{ $station->station_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Total Distance</label>
        <input type="number" step="0.1" name="total_distance" value="{{ $route->total_distance ?? '' }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($route) ? 'Update' : 'Add' }}</button>
</form>
@endsection
