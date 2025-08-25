@extends('admin.layout')

@section('title', 'User Feedback')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>User Feedback</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Request ID</th>
                    <th>Rating</th>
                    <th>Comments</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedbacks as $feedback)
                    <tr>
                        <td>{{ $feedback->id }}</td>
                        <td>{{ $feedback->user?->name ?? 'Guest' }}</td>
                        <td>{{ $feedback->request_id }}</td>
                        <td>{{ $feedback->rating }} ⭐</td>
                        <td>{{ Str::limit($feedback->comments, 50) }}</td>
                        <td>{{ $feedback->created_at->diffForHumans() }}</td>
                        
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No feedback yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $feedbacks->links() }}
    </div>
</div>
@endsection
