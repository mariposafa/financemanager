@extends('layouts.app')

@section('title', 'Manage Categories')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}" class="active"><i class="bi bi-tags"></i> Manage Categories</a>
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Manage Financial Report</a>
    <a href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection

@section('header', 'Manage Categories')

@section('content')
<div class="glass-card p-4 rounded-3 mb-4">
    <h5 class="fw-bold mb-3 gradient-text">Add New Category</h5>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Category name" required>
        </div>
        <div class="col-md-4">
            <select name="type" class="form-select" required>
                <option value="">Select type</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add</button>
        </div>
    </form>
</div>

<div class="glass-card p-4 rounded-3">
    <h5 class="fw-bold mb-3 gradient-text">Existing Categories</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td>{{ $cat->name }}</td>
                    <td>
                        <span class="badge {{ $cat->type == 'income' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                            {{ ucfirst($cat->type) }}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" 
                                onclick="editCategory({{ $cat->id }}, '{{ $cat->name }}', '{{ $cat->type }}')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">No categories found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select id="edit_type" name="type" class="form-select" required>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function editCategory(id, name, type) {
    const form = document.getElementById('editForm');
    form.action = `/admin/categories/${id}`;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_type').value = type;

    const modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    modal.show();
}
</script>
@endsection
