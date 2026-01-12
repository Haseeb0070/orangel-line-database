@extends('layouts.app')

@section('content')
<h1 class="mb-4">Revenue</h1>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Route</th>
            <th>Total Passengers</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($revenues as $revenue)
        <tr>
            <td>{{ $revenue->revenue_id }}</td>
            <td>{{ $revenue->route->route_id ?? '' }}</td>
            <td>{{ $revenue->total_passengers }}</td>
            <td>Rs {{ number_format($revenue->total_amount, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $revenues->links() }}
@endsection
