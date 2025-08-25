@extends('admin.layout')

@section('content')
<div class="container py-4">
    <h2>Upload Image</h2>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title (optional)</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Choose Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button class="btn btn-success">Upload</button>
    </form>
</div>
@endsection
