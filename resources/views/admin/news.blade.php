@extends('layouts.app')

@section('title', 'Manage News')
@section('header', 'News Management')
@section('subheader', 'Add, edit, or delete news articles here.')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a> 
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Manage Financial Report</a> 
    <a href="{{ route('admin.news.index') }}" class="active"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection

@section('content')
<div class="glass-card p-4 rounded-3">

    {{-- ✅ Add News Form --}}
    <h5 class="fw-bold gradient-text mb-3"><i class="bi bi-plus-circle"></i> Add News</h5>
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="mb-5">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required placeholder="Enter news title">
            </div>
            <div class="col-md-6">
                <label class="form-label">Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label">Content</label>
                <textarea name="content" rows="4" class="form-control" required placeholder="Write the news content..."></textarea>
            </div>
        </div>
        <div class="mt-3 text-end">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save
            </button>
        </div>
    </form>

    {{-- ✅ News List --}}
    <h5 class="fw-bold gradient-text mb-3"><i class="bi bi-list"></i> News List</h5>
    <div class="row g-4">
        @forelse($news as $item)
            <div class="col-md-4">
                <div class="glass-card p-3 rounded-3 h-100 shadow-sm">
                    @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" 
                             class="img-fluid rounded mb-3"
                             style="height:160px;object-fit:cover;width:100%;">
                    @endif

                    <h6 class="fw-bold">{{ $item->title }}</h6>
                    <p class="text-muted small mb-2">{{ $item->created_at->diffForHumans() }}</p>
                    <p>{{ Str::limit($item->content, 100) }}</p>

                    {{-- ✅ Action Buttons --}}
                    <div class="d-flex justify-content-between">
                        <!-- Edit Button -->
                        <button class="btn btn-sm btn-warning" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editModal{{ $item->id }}">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>

                        <!-- Delete Button -->
                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this news?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ✅ Edit Modal --}}
            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('admin.news.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit News</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Content</label>
                                    <textarea name="content" class="form-control" rows="4" required>{{ $item->content }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Current Image</label><br>
                                    @if($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}" 
                                             class="img-fluid rounded mb-2" 
                                             style="max-height:150px;">
                                    @else
                                        <p class="text-muted">No image uploaded.</p>
                                    @endif
                                    <input type="file" name="image" class="form-control mt-2" accept="image/*">
                                    <small class="text-muted">Leave blank if you don't want to change the image.</small>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <p class="text-muted">No news available.</p>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<style>
/* === MODAL FIX - layered correctly over glass and sidebar === */
.modal-backdrop.show {
    opacity: 0.6 !important;
    z-index: 2000 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
}

.modal {
    z-index: 2050 !important;
}

.modal-content {
    background: #fff !important;
    color: #000 !important;
    border-radius: 14px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 2100 !important;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}

/* Prevent glass card or sidebar from blocking modal clicks */
.glass-card,
.sidebar {
    position: relative !important;
    z-index: 1 !important;
}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // 🧩 Pindahkan semua modal ke <body>, biar nggak ketumpuk sidebar
  document.querySelectorAll('.modal').forEach(modal => {
    document.body.appendChild(modal);
  });
});
</script>
@endpush
