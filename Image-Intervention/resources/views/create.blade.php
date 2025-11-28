@extends('layout.app')

@section('content')

    <div class="container py-5">

        <h2 class="mb-4">Upload New Image</h2>
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Select Image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <button type="submit" class="btn btn-success">Upload</button>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Back</a>
        </form>

    </div>

@endsection
