@extends('layouts.app')

@section('title', 'My Transactions')

@section('sidebar')
    <nav class="sidebar-pastel-green d-flex flex-column align-items-start p-4 vh-100">
        <a href="{{ route('user.dashboard') }}" class="nav-link mb-2 px-0 py-2 w-100 d-flex align-items-center rounded-3 {{ request()->routeIs('user.dashboard') ? 'active-link' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('user.transactions') }}" class="nav-link mb-2 px-0 py-2 w-100 d-flex align-items-center rounded-3 {{ request()->routeIs('user.transactions') ? 'active-link' : '' }}">
            <i class="bi bi-receipt me-2"></i> <span>My Transactions</span>
        </a>
    </nav>
@endsection

@section('header', 'My Transactions')

@section('content')
    <div class="row mb-3">
        <div class="col-md-8">
            <div class="glass-card rounded-3 p-4 mb-4 bg-white bg-opacity-90 border-0 shadow-sm">
                <div class="d-flex flex-wrap align-items-center justify-content-between w-100 mb-3">
                    <h5 class="fw-bold mb-0 gradient-text">Filter & Export</h5>
                </div>
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Filter by Type</label>
                        <select name="type" class="form-select bg-success bg-opacity-10 border-0 shadow-sm rounded-pill">
                            <option value="">All Types</option>
                            <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select bg-success bg-opacity-10 border-0 shadow-sm rounded-pill">
                            <option value="date" {{ request('sort_by') == 'date' ? 'selected' : '' }}>Date</option>
                            <option value="amount" {{ request('sort_by') == 'amount' ? 'selected' : '' }}>Amount</option>
                            <option value="category" {{ request('sort_by') == 'category' ? 'selected' : '' }}>Category</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-success rounded-pill w-100 shadow-sm">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-success rounded-pill w-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#exportModal">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card rounded-3 p-4 mb-4 bg-white bg-opacity-90 border-0 shadow-sm h-100">
                <div class="d-flex flex-column align-items-center justify-content-center h-100">
                    <button class="btn btn-primary rounded-pill w-100 shadow-sm py-3" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                        <i class="bi bi-plus-circle me-2"></i> Add New Transaction
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3 bg-white bg-opacity-90 border-0 shadow-sm p-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trans)
                        <tr>
                            <td>{{ $trans->date->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge px-3 py-2 rounded-pill {{ $trans->type == 'income' ? 'bg-success bg-opacity-25 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ ucfirst($trans->type) }}
                                </span>
                            </td>
                            <td>{{ $trans->category }}</td>
                            <td>Rp {{ number_format($trans->amount, 0, ',', '.') }}</td>
                            <td>{{ $trans->notes }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editTransaction({{ $trans->id }}, '{{ $trans->date->format('Y-m-d') }}', '{{ $trans->type }}', '{{ $trans->category }}', {{ $trans->amount }}, '{{ $trans->notes }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('user.transactions.delete', $trans) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No transactions found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>

    <!-- Add Transaction Modal -->
    <div class="modal fade" id="addTransactionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('user.transactions.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add Transaction</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (Rp)</label>
                            <input type="number" name="amount" class="form-control" required min="0" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Transaction Modal -->
    <div class="modal fade" id="editTransactionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Transaction</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" id="edit_date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select id="edit_type" name="type" class="form-select" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" id="edit_category" name="category" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (Rp)</label>
                            <input type="number" id="edit_amount" name="amount" class="form-control" required min="0" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea id="edit_notes" name="notes" class="form-control" rows="3"></textarea>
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

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('user.export') }}" method="GET">
                    <div class="modal-header">
                        <h5 class="modal-title">Export Transactions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">All Types</option>
                                <option value="income">Income Only</option>
                                <option value="expense">Expense Only</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-download"></i> Export CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function editTransaction(id, date, type, category, amount, notes) {
    document.getElementById('editForm').action = `/user/transactions/${id}`;
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_notes').value = notes;
    new bootstrap.Modal(document.getElementById('editTransactionModal')).show();
}
</script>
@endsection

@push('styles')
<style>
body {
    background: linear-gradient(135deg, #eafceb, #c9f4c5 60%, #bae7d7 100%);
}

.glass-card {
    background: rgba(216, 247, 224, 0.70);
    box-shadow: 0 6px 32px 0 rgba(39, 174, 96, 0.13);
    border-radius: 24px;
    border: 1px solid rgba(189, 231, 196, 0.11);
    backdrop-filter: blur(3px);
}

@media (max-width: 768px) {
    .glass-card h3 {
        font-size: 1rem;
    }
}
</style>
@endpush