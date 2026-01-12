@extends('layouts.app')

@section('content')
<h1 class="mb-4">Routes</h1>

<a href="{{ route('routes.create') }}" class="btn btn-primary mb-3">Add Route</a>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Train</th>
            <th>Source</th>
            <th>Destination</th>
            <th>Total Distance</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($routes as $route)
        <tr>
            <td>{{ $route->route_id }}</td>
            <td>{{ $route->train->train_number ?? '' }}</td>
            <td>{{ $route->source->station_name ?? '' }}</td>
            <td>{{ $route->destination->station_name ?? '' }}</td>
            <td>{{ $route->total_distance }}</td>
            <td>
                <a href="{{ route('routes.edit', $route->route_id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('routes.destroy', $route->route_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $routes->links() }}
@endsection
