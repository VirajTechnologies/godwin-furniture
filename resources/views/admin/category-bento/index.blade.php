@extends('layouts.admin')

@section('title', 'Homepage Category Grid')
@section('page_title', 'Homepage Category Grid')

@section('breadcrumb')
    <li class="breadcrumb-item active">Category Grid</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0">
                        <i class="ri-layout-grid-line align-bottom me-1 text-primary"></i>
                        Homepage Bento Category Grid (8 Slots)
                    </h5>
                    <a href="{{ route('store.home') }}#category-bento" target="_blank" class="btn btn-sm btn-soft-primary">
                        <i class="ri-external-link-line me-1"></i> Preview on Storefront
                    </a>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Customize the 8 tiles shown in the 4-column Bento Grid below Customer Reviews on the homepage. Assign any Product Category, upload an image, and edit the badge, title, and subtitle for each slot.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 72px;">Image</th>
                                    <th style="width: 210px;">Grid Position</th>
                                    <th>Title &amp; Badge</th>
                                    <th>Linked Category</th>
                                    <th style="width: 100px;">Status</th>
                                    <th class="text-end" style="width: 100px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tiles as $tile)
                                    <tr>
                                        <td>
                                            <img src="{{ $tile->imageUrl() }}"
                                                 alt="{{ $tile->title }}"
                                                 class="rounded object-fit-cover"
                                                 style="width: 56px; height: 56px; border: 1px solid var(--vz-border-color);">
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary">Slot {{ $tile->slot }}</span>
                                            <div class="small text-muted mt-1">{{ \App\Models\HomepageBentoTile::slotPositionLabel($tile->slot) }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $tile->title }}</div>
                                            @if ($tile->badge)
                                                <span class="badge bg-secondary-subtle text-secondary me-1">{{ $tile->badge }}</span>
                                            @endif
                                            @if ($tile->subtitle)
                                                <span class="small text-muted">{{ \Illuminate\Support\Str::limit($tile->subtitle, 60) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($tile->category)
                                                <span class="badge bg-info-subtle text-info">{{ $tile->category->name }}</span>
                                            @else
                                                <span class="small text-muted">Search by title</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $tile->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $tile->is_active ? 'Visible' : 'Hidden' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.category-bento.edit', $tile) }}" class="btn btn-sm btn-primary">
                                                <i class="ri-pencil-line me-1"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
