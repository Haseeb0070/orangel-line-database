@extends('layouts.app')

@section('content')
<h1 class="mb-4">Tickets</h1>

<a href="{{ route('tickets.create') }}" class="btn btn-primary mb-3">Add Ticket</a>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Passenger</th>
            <th>Route</th>
            <th>Date of Travel</th>
            <th>Fare Amount</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->ticket_id }}</td>
            <td>{{ $ticket->passenger->name ?? '' }}</td>
            <td>{{ $ticket->route->route_id ?? '' }}</td>
            <td>{{ $ticket->date_of_travel }}</td>
            <td>{{ $ticket->fare_amount }}</td>
            <td>
                <a href="{{ route('tickets.edit', $ticket->ticket_id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('tickets.destroy', $ticket->ticket_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $tickets->links() }}
@endsection
