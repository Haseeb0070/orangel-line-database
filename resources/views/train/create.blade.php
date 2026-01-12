@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($train) ? 'Edit' : 'Add' }} Train</h1>

<form action="{{ isset($train) ? route('trains.update', $train->train_id) : route('trains.store') }}" method="POST">
    @csrf
    @if(isset($train))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Train Number</label>
        <input type="text" name="train_number" value="{{ $train->train_number ?? '' }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Capacity</label>
        <input type="number" name="capacity" value="{{ $train->capacity ?? '' }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($train) ? 'Update' : 'Add' }}</button>
</form>
@endsection
