@extends('layouts.app') {{-- or your main layout --}}
@section('title', 'feedback')

@section('content')
<form action="{{ route('user.feedback_store', $emergencyRequest->id) }}" method="POST">
    @csrf
    <input type="hidden" name="request_id" value="{{ $emergencyRequest->id }}">
    
    <div class="mb-3">
        <label for="rating">Rating</label>
        <select name="rating" id="rating" class="form-control" required>
            <option value="">-- Select --</option>
            <option value="1">⭐</option>
            <option value="2">⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="comments">Comments</label>
        <textarea name="comments" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit Feedback</button>
</form>
@endsection
