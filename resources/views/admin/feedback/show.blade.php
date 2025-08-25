@extends('admin.layout')

@section('title', 'Feedback Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Feedback #{{ $feedback->id }}</h3>
    </div>
    <div class="card-body">
        <p><strong>User:</strong> {{ $feedback->user?->name ?? 'Guest' }}</p>
        <p><strong>Request ID:</strong> {{ $feedback->request_id }}</p>
        <p><strong>Rating:</strong> {{ $feedback->rating }} ⭐</p>
        <p><strong>Comments:</strong> {{ $feedback->comments }}</p>
        <p><strong>Submitted:</strong> {{ $feedback->created_at->format('d M Y, H:i') }}</p>
    </div>
</div>
@endsection
