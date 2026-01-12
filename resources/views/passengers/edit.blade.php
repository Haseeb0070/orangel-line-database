@extends('layouts.app')

@section('content')
<h1 class="mb-4">{{ isset($passenger) ? 'Edit' : 'Add' }} Passenger</h1>

<form action="{{ isset($passenger) ? route('passengers.update', $passenger->passenger_id) : route('passengers.store') }}" method="POST">
    @csrf
    @if(isset($passenger))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ $passenger->name ?? '' }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" value="{{ $passenger->age ?? '' }}" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Gender</label>
        <select name="gender" class="form-control" required>
            <option value="male" {{ (isset($passenger) && $passenger->gender=='male')?'selected':'' }}>Male</option>
            <option value="female" {{ (isset($passenger) && $passenger->gender=='female')?'selected':'' }}>Female</option>
            <option value="unknown" {{ (isset($passenger) && $passenger->gender=='unknown')?'selected':'' }}>Unknown</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">{{ isset($passenger) ? 'Update' : 'Add' }}</button>
</form>
@endsection
