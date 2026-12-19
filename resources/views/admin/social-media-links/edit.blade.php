@extends('admin.layouts.admin')

@section('title', 'Edit Social Media Link')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Social Media Link</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.social-media-links.update', $socialMediaLink->id) }}" method="POST">
               @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                        <option value="" disabled>Select Type</option>
                        <option value="facebook" {{ old('type', $socialMediaLink->type) == 'facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="instagram" {{ old('type', $socialMediaLink->type) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="x" {{ old('type', $socialMediaLink->type) == 'x' ? 'selected' : '' }}>X</option>
                        <option value="youtube" {{ old('type', $socialMediaLink->type) == 'youtube' ? 'selected' : '' }}>YouTube</option>
                        <option value="tiktok" {{ old('type', $socialMediaLink->type) == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @php $defaultLocale = config('app.locale', 'id'); @endphp
                <div class="mb-3">
                    <label for="platform_name" class="form-label">Platform Name ({{ strtoupper($defaultLocale) }})</label>
                    <input type="text" name="translations[{{ $defaultLocale }}][platform_name]" id="platform_name" class="form-control @error('translations.'.$defaultLocale.'.platform_name') is-invalid @enderror" value="{{ old('translations.'.$defaultLocale.'.platform_name', $translation->platform_name ?? '') }}" required>
                    @error('translations.'.$defaultLocale.'.platform_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="link" class="form-label">Link</label>
                    <input type="url" name="link" id="link" class="form-control @error('link') is-invalid @enderror" value="{{ old('link', $socialMediaLink->link) }}" required placeholder="https://">
                    @error('link')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $socialMediaLink->status) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Status</label>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.social-media-links.index') }}" class="btn btn-secondary me-2">Back</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection