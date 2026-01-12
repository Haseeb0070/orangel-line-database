@extends('layouts.app')

@section('content')
<h1 class="mb-4">Trains</h1>

<a href="{{ route('trains.create') }}" class="btn btn-primary mb-3">Add Train</a>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Train Number</th>
            <th>Capacity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trains as $train)
        <tr>
            <td>{{ $train->train_id }}</td>
            <td>{{ $train->train_number }}</td>
            <td>{{ $train->capacity }}</td>
            <td>
                <a href="{{ route('trains.edit', $train->train_id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('trains.destroy', $train->train_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $trains->links() }}
@endsection
