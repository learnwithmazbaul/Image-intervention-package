@extends('layout.app')

@section('content')

    <div class="container py-5">

        <h2 class="mb-4">Edit Image</h2>

        <div class="mb-3">
            <p>Current Image:</p>
            <img src="{{ asset($image->image) }}" width="200" class="img-thumbnail">
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('images.update',$image->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Replace Image (optional)</label>
                <input type="file" class="form-control" name="image">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Back</a>
        </form>

    </div>

@endsection
