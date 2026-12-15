@extends('layouts.admin')

@section('title', $reel->exists ? 'Edit Instagram Reel' : 'Add Instagram Reel')
@section('page_title', $reel->exists ? 'Edit Instagram Reel' : 'Add Instagram Reel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.instagram-reels.index') }}">Instagram Reels</a></li>
    <li class="breadcrumb-item active">{{ $reel->exists ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">{{ $reel->exists ? 'Edit Reel' : 'New Instagram Reel' }}</h5>
                    <a href="{{ route('admin.instagram-reels.index') }}" class="btn btn-sm btn-light">Back to Reels</a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ $reel->exists ? route('admin.instagram-reels.update', $reel) : route('admin.instagram-reels.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        @if ($reel->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="caption" class="form-label required">Caption / Title</label>
                            <input type="text"
                                   id="caption"
                                   name="caption"
                                   value="{{ old('caption', $reel->caption) }}"
                                   class="form-control @error('caption') is-invalid @enderror"
                                   maxlength="255"
                                   required
                                   placeholder="e.g. Modern CRCA metal sofa crafted by GODWIN">
                        </div>

                        <div class="mb-3">
                            <label for="reel_url" class="form-label">Instagram Reel URL</label>
                            <input type="url"
                                   id="reel_url"
                                   name="reel_url"
                                   value="{{ old('reel_url', $reel->reel_url) }}"
                                   class="form-control @error('reel_url') is-invalid @enderror"
                                   maxlength="500"
                                   placeholder="https://www.instagram.com/reel/SHORTCODE/">
                            <div class="form-text">Paste the full Reel URL from &#64;godwin_groups to embed and play it directly in the popup.</div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="thumbnail" class="form-label">Cover Thumbnail Image</label>
                                <input type="file"
                                       id="thumbnail"
                                       name="thumbnail"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="form-control @error('thumbnail') is-invalid @enderror">
                                <div class="form-text">Recommended 9:16 portrait JPG/PNG/WebP (max 4 MB).</div>
                                @if ($reel->thumbnail_path)
                                    <div class="mt-2 d-flex align-items-center gap-2">
                                        <img src="{{ $reel->thumbnailUrl() }}" alt="Current cover" class="rounded object-fit-cover" style="width: 48px; height: 68px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove_thumbnail" name="remove_thumbnail" value="1">
                                            <label class="form-check-label small text-danger" for="remove_thumbnail">Remove current cover</label>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="video" class="form-label">Direct Video Upload (MP4 / WebM)</label>
                                <input type="file"
                                       id="video"
                                       name="video"
                                       accept="video/mp4,video/webm,video/quicktime"
                                       class="form-control @error('video') is-invalid @enderror">
                                <div class="form-text">Optional (max 50 MB). Plays natively in the popup with autoplay &amp; no Instagram login prompt.</div>
                                @if ($reel->video_path)
                                    <div class="mt-2">
                                        <span class="badge bg-primary-subtle text-primary me-2">Video uploaded</span>
                                        <div class="form-check d-inline-block">
                                            <input class="form-check-input" type="checkbox" id="remove_video" name="remove_video" value="1">
                                            <label class="form-check-label small text-danger" for="remove_video">Remove video</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number"
                                       id="sort_order"
                                       name="sort_order"
                                       value="{{ old('sort_order', $reel->sort_order ?? 0) }}"
                                       min="0"
                                       max="9999"
                                       class="form-control @error('sort_order') is-invalid @enderror">
                            </div>
                            <div class="col-md-8 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $reel->is_active ?? true))>
                                    <label class="form-check-label" for="is_active">Active (show on homepage)</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line align-bottom me-1"></i> {{ $reel->exists ? 'Update Reel' : 'Save Reel' }}
                            </button>
                            <a href="{{ route('admin.instagram-reels.index') }}" class="btn btn-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
