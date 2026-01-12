    @extends('layouts.app')

    @section('content')
    <h1 class="mb-4">Passengers</h1>

    <a href="{{ route('passengers.create') }}" class="btn btn-primary mb-3">Add Passenger</a>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($passengers as $passenger)
            <tr>
                <td>{{ $passenger->passenger_id }}</td>
                <td>{{ $passenger->name }}</td>
                <td>{{ $passenger->age }}</td>
                <td>{{ $passenger->gender }}</td>
                <td>
                    <a href="{{ route('passengers.edit', $passenger->passenger_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('passengers.destroy', $passenger->passenger_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $passengers->links() }}
    @endsection
