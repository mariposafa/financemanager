@extends('layouts.app')

@section('title', 'All Transactions')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}" class="active"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a> 
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Financial Report</a> 
    <a href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i> Manage News</a>   
@endsection

@section('header', 'All Transactions')
@section('subheader', 'View, add, edit, or delete all transactions across users.')

@section('content')
<div class="glass-card p-4 rounded-3 mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Filter by User</label>
            <select name="user_id" class="form-select border-0 shadow-sm">
                <option value="">All Users</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Type</label>
            <select name="type" class="form-select border-0 shadow-sm">
                <option value="">All</option>
                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary shadow-sm w-100">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>
        <div class="col-md-3 text-end">
            <button type="button" class="btn btn-success shadow-sm w-100" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                <i class="bi bi-plus-circle"></i> Add Transaction
            </button>
        </div>
    </form>
</div>

<div class="glass-card rounded-3 p-4">
    <h5 class="fw-bold gradient-text mb-3"><i class="bi bi-table"></i> All Transactions</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>User</th>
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
                        <td>{{ $trans->user->name }}</td>
                        <td>{{ $trans->date->format('Y-m-d') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $trans->type == 'income' ? 'bg-success bg-opacity-25 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ ucfirst($trans->type) }}
                            </span>
                        </td>
                        <td>{{ $trans->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($trans->amount, 0, ',', '.') }}</td>
                        <td>{{ $trans->notes ?: '-' }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning"
                                onclick="editTransaction({{ $trans->id }}, '{{ $trans->date->format('Y-m-d') }}', '{{ $trans->type }}', {{ $trans->category_id ?? 'null' }}, {{ $trans->amount }}, '{{ $trans->notes }}', {{ $trans->user_id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.transactions.delete', $trans->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this transaction?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $transactions->links() }}</div>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.transactions.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">User</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">Select user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required id="add_type">
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_id" id="add_category_id" class="form-select" required>
                                <option value="">Select category</option>
                                @foreach($incomeCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="income">{{ $cat->name }}</option>
                                @endforeach
                                @foreach($expenseCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="expense">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount (Rp)</label>
                            <input type="number" name="amount" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">User</label>
                            <select id="edit_user_id" name="user_id" class="form-select" required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" id="edit_date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select id="edit_type" name="type" class="form-select" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select id="edit_category_id" name="category_id" class="form-select" required>
                                @foreach($incomeCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="income">{{ $cat->name }}</option>
                                @endforeach
                                @foreach($expenseCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="expense">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount</label>
                            <input type="number" id="edit_amount" name="amount" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notes</label>
                            <textarea id="edit_notes" name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
/* ======== FIX: Hilangkan tombol panah besar & ruang kosong ======== */
button[aria-label*="Toggle"],
button[class*="toggle"],
button[class*="collapse"],
button[class*="menu"],
svg[width="512"],
svg[height="512"],
svg[viewBox="0 0 512 512"],
svg path[d*="M"],
.sidebar-toggle,
.offcanvas-toggle {
    display: none !important;
    visibility: hidden !important;
    width: 0 !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
}
main, .content-wrapper, .app-content {
    margin-left: 0 !important;
    padding-left: 0 !important;
}
i.bi { font-size: 1rem !important; vertical-align: middle; }
body { background-color: #f8f9fa !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function filterCategories(typeSelect, categorySelect) {
        const selectedType = typeSelect.value;
        for (const option of categorySelect.options) {
            if (!option.value) continue;
            option.style.display = (option.dataset.type === selectedType) ? 'block' : 'none';
        }
        categorySelect.value = '';
    }

    const addType = document.getElementById('add_type');
    const addCategory = document.getElementById('add_category_id');
    if (addType && addCategory) {
        addType.addEventListener('change', () => filterCategories(addType, addCategory));
        filterCategories(addType, addCategory);
    }

    window.editTransaction = function(id, date, type, categoryId, amount, notes, userId) {
        const form = document.getElementById('editForm');
        form.action = `/admin/transactions/${id}`;
        document.getElementById('edit_date').value = date;
        document.getElementById('edit_type').value = type;
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_amount').value = amount;
        document.getElementById('edit_notes').value = notes;

        const categorySelect = document.getElementById('edit_category_id');
        for (const option of categorySelect.options) {
            if (!option.value) continue;
            option.style.display = (option.dataset.type === type) ? 'block' : 'none';
        }
        categorySelect.value = categoryId || '';

        const modal = new bootstrap.Modal(document.getElementById('editTransactionModal'));
        modal.show();
    };
});
</script>
@endsection
