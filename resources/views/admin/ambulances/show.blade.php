@extends('admin.layout')

@section('title', 'Ambulance Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Ambulance Details</h3>
    </div>
    <div class="card-body">
        <p><b>ID:</b> {{ $ambulance->id }}</p>
        <p><b>Name:</b> {{ $ambulance->name }}</p>
        <p><b>Driver:</b> {{ $ambulance->driver_name }}</p>
        <p><b>Status:</b> {{ $ambulance->status }}</p>
        <p><b>Location:</b> {{ $ambulance->lat }}, {{ $ambulance->lng }}</p>
    </div>
</div>
@endsection
