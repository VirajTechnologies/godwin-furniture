@extends('layouts.admin')

@section('title', 'Instagram Reels')
@section('page_title', 'Instagram Reels')

@section('breadcrumb')
    <li class="breadcrumb-item active">Instagram Reels</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center flex-wrap gap-2">
                    <h5 class="card-title mb-0 flex-grow-1">
                        <i class="ri-instagram-line align-bottom me-1 text-primary"></i>
                        Homepage Reels (&#64;{{ trim((string) config('services.instagram.username', 'godwin_groups'), '@ ') }})
                    </h5>
                    <a href="{{ route('admin.instagram-reels.create') }}" class="btn btn-primary">
                        <i class="ri-add-line align-bottom me-1"></i> Add Reel
                    </a>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Add Instagram Reel links (e.g. <code>https://www.instagram.com/reel/SHORTCODE/</code>) or upload MP4 videos directly. Active reels appear right below the homepage hero section and play in a popup when clicked.
                    </p>

                    @if ($reels->isEmpty())
                        <div class="text-center py-5">
                            <h5 class="mb-2">No reels added yet</h5>
                            <p class="text-muted mb-3">Add your first reel from &#64;godwin_groups or upload an MP4 video.</p>
                            <a href="{{ route('admin.instagram-reels.create') }}" class="btn btn-primary">
                                <i class="ri-add-line align-bottom me-1"></i> Add Reel
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 72px;">Cover</th>
                                        <th>Caption</th>
                                        <th>Source</th>
                                        <th style="width: 90px;">Order</th>
                                        <th style="width: 110px;">Status</th>
                                        <th class="text-end" style="width: 170px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reels as $reel)
                                        <tr>
                                            <td>
                                                <img src="{{ $reel->thumbnailUrl() }}"
                                                     alt="{{ $reel->caption }}"
                                                     class="rounded object-fit-cover"
                                                     style="width: 48px; height: 68px; border: 1px solid var(--vz-border-color);">
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $reel->caption }}</div>
                                                @if ($reel->reel_url)
                                                    <a href="{{ $reel->reel_url }}" target="_blank" rel="noopener" class="small text-muted">
                                                        {{ \Illuminate\Support\Str::limit($reel->reel_url, 55) }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($reel->video_path)
                                                    <span class="badge bg-primary-subtle text-primary">MP4 Video</span>
                                                @endif
                                                @if ($reel->shortcode)
                                                    <span class="badge bg-info-subtle text-info">Instagram Embed</span>
                                                @endif
                                            </td>
                                            <td>{{ $reel->sort_order }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.instagram-reels.status', $reel) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $reel->is_active ? 'btn-soft-success' : 'btn-soft-secondary' }}">
                                                        {{ $reel->is_active ? 'Active' : 'Hidden' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <a href="{{ route('admin.instagram-reels.edit', $reel) }}" class="btn btn-sm btn-soft-primary me-1" title="Edit">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.instagram-reels.destroy', $reel) }}" class="d-inline" onsubmit="return confirm('Delete this reel?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-soft-danger" title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
