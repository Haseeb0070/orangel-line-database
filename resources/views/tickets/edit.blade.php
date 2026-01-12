@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($ticket) ? 'Edit' : 'Add' }} Ticket</h1>

<form action="{{ isset($ticket) ? route('tickets.update', $ticket->ticket_id) : route('tickets.store') }}" method="POST">
    @csrf
    @if(isset($ticket))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Passenger</label>
        <select name="passenger_id" class="form-control" required>
            @foreach($passengers as $passenger)
                <option value="{{ $passenger->passenger_id }}" {{ (isset($ticket) && $ticket->passenger_id==$passenger->passenger_id)?'selected':'' }}>
                    {{ $passenger->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Route</label>
        <select name="route_id" class="form-control" required>
            @foreach($routes as $route)
                <option value="{{ $route->route_id }}" {{ (isset($ticket) && $ticket->route_id==$route->route_id)?'selected':'' }}>
                    Route {{ $route->route_id }} ({{ $route->source->station_name ?? '' }} → {{ $route->destination->station_name ?? '' }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Date of Travel</label>
        <input type="date" name="date_of_travel" value="{{ $ticket->date_of_travel ?? '' }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Fare Amount</label>
        <input type="number" step="0.01" name="fare_amount" value="{{ $ticket->fare_amount ?? '' }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($ticket) ? 'Update' : 'Add' }}</button>
</form>
@endsection
