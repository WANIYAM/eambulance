@extends('admin.layout')

@section('title', 'User Feedbacks')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">All User Feedbacks</h2>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Request ID</th>
                <th>Rating</th>
                <th>Comments</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($feedbacks as $fb)
                <tr>
                    <td>{{ $fb->id }}</td>
                    <td>{{ $fb->user->name ?? 'N/A' }}</td>
                    <td>#{{ $fb->request->id ?? '-' }}</td>
                    <td>
                        ⭐ {{ $fb->rating }}
                    </td>
                    <td>{{ $fb->comments ?? '-' }}</td>
                    <td>{{ $fb->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No feedback yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
