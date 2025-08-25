@extends('layouts.app')

@section('title', 'Give Feedback')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Feedback for Request #{{ $request->id }}</h2>

    <form action="{{ route('user.feedback_submit', $request->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="rating" class="form-label">Rating (1-5)</label>
            <select name="rating" id="rating" class="form-control" required>
                <option value="">Select Rating</option>
                @for($i=1; $i<=5; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="mb-3">
            <label for="comments" class="form-label">Comments</label>
            <textarea name="comments" id="comments" rows="3" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Submit Feedback</button>
    </form>
</div>
@endsection
