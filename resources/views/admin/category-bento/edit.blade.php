@extends('layouts.admin')

@section('title', 'Edit Grid Slot #'.$tile->slot)
@section('page_title', 'Edit Grid Slot #'.$tile->slot)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.category-bento.index') }}">Category Grid</a></li>
    <li class="breadcrumb-item active">Slot #{{ $tile->slot }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">Slot #{{ $tile->slot }} — {{ \App\Models\HomepageBentoTile::slotPositionLabel($tile->slot) }}</h5>
                    </div>
                    <a href="{{ route('admin.category-bento.index') }}" class="btn btn-sm btn-light">Back to Grid</a>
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

                    <form method="POST" action="{{ route('admin.category-bento.update', $tile) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Product Category</label>
                                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">— None (search by title) —</option>
                                    @foreach ($categories as $cat)
                                        @php
                                            $catLabel = $cat->parent ? $cat->parent->name.' → '.$cat->name : $cat->name;
                                        @endphp
                                        <option value="{{ $cat->id }}" @selected((int) old('category_id', $tile->category_id) === $cat->id)>
                                            {{ $catLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Clicking this tile on the homepage will open this product category.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="badge" class="form-label">Badge / Pill Label</label>
                                <input type="text"
                                       id="badge"
                                       name="badge"
                                       value="{{ old('badge', $tile->badge) }}"
                                       class="form-control @error('badge') is-invalid @enderror"
                                       maxlength="60"
                                       placeholder="e.g. Signature, 10 Yr, New">
                                <div class="form-text">On Slot #4, this displays inside the circular ring (e.g. <code>10 Yr</code> or <code>98%</code>).</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="title" class="form-label required">Title</label>
                                <input type="text"
                                       id="title"
                                       name="title"
                                       value="{{ old('title', $tile->title) }}"
                                       class="form-control @error('title') is-invalid @enderror"
                                       maxlength="120"
                                       required>
                            </div>

                            <div class="col-md-5">
                                <label for="cta_label" class="form-label">Link / CTA Label</label>
                                <input type="text"
                                       id="cta_label"
                                       name="cta_label"
                                       value="{{ old('cta_label', $tile->cta_label) }}"
                                       class="form-control @error('cta_label') is-invalid @enderror"
                                       maxlength="60"
                                       placeholder="e.g. Explore Sofas">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subtitle" class="form-label">Subtitle / Description</label>
                            <textarea id="subtitle"
                                      name="subtitle"
                                      rows="2"
                                      class="form-control @error('subtitle') is-invalid @enderror"
                                      maxlength="255">{{ old('subtitle', $tile->subtitle) }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="image" class="form-label">Upload Tile Image</label>
                                <input type="file"
                                       id="image"
                                       name="image"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="form-control @error('image') is-invalid @enderror">
                                <div class="form-text">JPG, PNG, or WebP (max 5 MB).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="image_url" class="form-label">Or Image URL</label>
                                <input type="url"
                                       id="image_url"
                                       name="image_url"
                                       value="{{ old('image_url') }}"
                                       class="form-control @error('image_url') is-invalid @enderror"
                                       maxlength="500"
                                       placeholder="https://...">
                            </div>
                        </div>

                        <div class="mb-4 d-flex align-items-center gap-3">
                            <img src="{{ $tile->imageUrl() }}" alt="{{ $tile->title }}" class="rounded object-fit-cover" style="width: 90px; height: 90px; border: 1px solid var(--vz-border-color);">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $tile->is_active))>
                                <label class="form-check-label" for="is_active">Visible on homepage</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line align-bottom me-1"></i> Save Changes
                            </button>
                            <a href="{{ route('admin.category-bento.index') }}" class="btn btn-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
