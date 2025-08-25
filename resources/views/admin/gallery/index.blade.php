@extends('admin.layout')

@section('content')
<div class="container py-4">
    <h2>Gallery</h2>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-success mb-3">Upload New Image</a>

    <div class="row">
        @foreach($images as $img)
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img src="{{ asset('storage/'.$img->image) }}" class="card-img-top" alt="Gallery Image">
                    <div class="card-body">
                        <p>{{ $img->title }}</p>
                        <form action="{{ route('admin.gallery.destroy', $img) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete image?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
