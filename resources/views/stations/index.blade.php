@extends('layouts.app')

@section('content')
<h1 class="mb-4">Stations</h1>

<a href="{{ route('stations.create') }}" class="btn btn-primary mb-3">Add Station</a>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Station Name</th>
            <th>Opening Time</th>
            <th>Closing Time</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stations as $station)
        <tr>
            <td>{{ $station->station_id }}</td>
            <td>{{ $station->station_name }}</td>
            <td>{{ $station->opening_time }}</td>
            <td>{{ $station->closing_time }}</td>
            <td>
                <a href="{{ route('stations.edit', $station->station_id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('stations.destroy', $station->station_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $stations->links() }}
@endsection
