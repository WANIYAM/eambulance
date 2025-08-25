@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Ambulance Types & Costs</h2>
    <div class="row">
        @foreach($ambulances as $ambulance)
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    @if($ambulance->image)
                        <img src="{{ asset($ambulance->image) }}" class="card-img-top" alt="{{ $ambulance->type }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $ambulance->type }}</h5>
                        <p class="card-text">
                            Vehicle No: <strong>{{ $ambulance->vehicle_number }}</strong><br>
                            Equipment: <strong>{{ ucfirst($ambulance->equipment_level) }}</strong><br>
                            Status: <span class="badge bg-{{ $ambulance->current_status == 'available' ? 'success' : 'secondary' }}">
                                {{ ucfirst($ambulance->current_status) }}
                            </span><br>
                            Cost: <strong>Rs. {{ number_format($ambulance->cost, 2) }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
