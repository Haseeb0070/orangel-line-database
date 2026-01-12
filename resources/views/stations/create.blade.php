@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($station) ? 'Edit' : 'Add' }} Station</h1>

<form action="{{ isset($station) ? route('stations.update', $station->station_id) : route('stations.store') }}" method="POST">
    @csrf
    @if(isset($station))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Station Name</label>
        <input type="text" name="station_name" value="{{ $station->station_name ?? '' }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Opening Time</label>
        <input type="time" name="opening_time" value="{{ $station->opening_time ?? '' }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Closing Time</label>
        <input type="time" name="closing_time" value="{{ $station->closing_time ?? '' }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($station) ? 'Update' : 'Add' }}</button>
</form>
@endsection
