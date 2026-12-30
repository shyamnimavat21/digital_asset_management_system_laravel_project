@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 650px;">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ isset($asset) ? 'Edit Asset' : 'Upload New Asset' }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ isset($asset) ? route('assets.update', $asset) : route('assets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($asset))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Asset Title *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $asset->title ?? '') }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select @error('category') is-invalid @enderror">
                    @foreach(['Images', 'Documents', 'Videos', 'Branding', 'Archives'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $asset->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $asset->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">File {{ isset($asset) ? '(Optional — leave blank to keep existing file)' : '*' }}</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                <div class="form-text">Allowed: jpg, png, gif, webp, pdf, mp4, mov, docx, xlsx, zip (Max: 50MB)</div>
                @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ isset($asset) ? 'Update Asset' : 'Upload Asset' }}</button>
                <a href="{{ route('assets.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
