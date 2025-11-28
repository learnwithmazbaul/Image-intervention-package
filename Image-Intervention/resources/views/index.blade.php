@extends('layout.app')

@section('content')

    <div class="container py-5">

        <div class="d-flex justify-content-between mb-4">
            <h2>All Images</h2>
            <a href="{{ route('images.create') }}" class="btn btn-primary">+ Add New Image</a>
        </div>

        <div class="row">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @forelse ($images as $image)
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset($image->image) }}" class="card-img-top" alt="Image">

                        <div class="card-body text-center">
                            <a href="{{ route('images.edit', $image->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('images.destroy', $image->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p>No images found.</p>
            @endforelse
        </div>

    </div>
@endsection
