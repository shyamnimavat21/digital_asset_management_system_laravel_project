@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Digital Assets</h5>
        <form action="{{ route('assets.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title or category..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
            @if(request('search'))
                <a href="{{ route('assets.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Size</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                <tr>
                    <td style="width: 80px;">
                        @if(str_starts_with($asset->file_type, 'image/'))
                            <img src="{{ asset('storage/' . $asset->file_path) }}" alt="{{ $asset->title }}" class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">
                        @else
                            <span class="badge bg-secondary">FILE</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('assets.show', $asset) }}" class="text-decoration-none fw-semibold">{{ $asset->title }}</a>
                        <div class="text-muted small">{{ $asset->original_name }}</div>
                    </td>
                    <td><span class="badge bg-info text-dark">{{ $asset->category }}</span></td>
                    <td class="small text-muted">{{ $asset->file_type }}</td>
                    <td class="small">{{ number_format($asset->file_size / 1024, 1) }} KB</td>
                    <td class="text-end">
                        <a href="{{ asset('storage/' . $asset->file_path) }}" download="{{ $asset->original_name }}" class="btn btn-sm btn-outline-success">Download</a>
                        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this asset permanently?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No digital assets found. Click "+ Upload Asset" to add one.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($assets->hasPages())
    <div class="card-footer bg-white">
        {{ $assets->links() }}
    </div>
    @endif
</div>
@endsection
