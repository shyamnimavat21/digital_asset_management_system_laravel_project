@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $asset->title }}</h5>
        <a href="{{ route('assets.index') }}" class="btn btn-sm btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 text-center mb-3">
                @if(str_starts_with($asset->file_type, 'image/'))
                    <img src="{{ asset('storage/' . $asset->file_path) }}" class="img-fluid rounded border" alt="{{ $asset->title }}">
                @else
                    <div class="p-5 bg-light border rounded">
                        <p class="mb-2 fw-bold">{{ $asset->original_name }}</p>
                        <a href="{{ asset('storage/' . $asset->file_path) }}" target="_blank" class="btn btn-primary">Open File</a>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <p><strong>Category:</strong> {{ $asset->category }}</p>
                <p><strong>Original Filename:</strong> {{ $asset->original_name }}</p>
                <p><strong>MIME Type:</strong> {{ $asset->file_type }}</p>
                <p><strong>Size:</strong> {{ number_format($asset->file_size / 1024, 2) }} KB</p>
                <p><strong>Uploaded:</strong> {{ $asset->created_at->format('d M Y, h:i A') }}</p>
                <p><strong>Description:</strong><br>{{ $asset->description ?: 'No description provided.' }}</p>
                <hr>
                <a href="{{ asset('storage/' . $asset->file_path) }}" download="{{ $asset->original_name }}" class="btn btn-success">Download</a>
                <a href="{{ route('assets.edit', $asset) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection
