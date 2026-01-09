@extends('layouts.app')

@section('title', 'Budgeting & Planning')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}" class="active"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.news') }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', 'Budgeting & Planning')
@section('subheader', 'View and manage your assigned budgets.')

@section('content')
<div class="glass-card p-4 rounded-3 mb-4">
    <h5 class="fw-bold gradient-text mb-3"><i class="bi bi-clipboard-data"></i> Budget Overview</h5>

    @if($budgets->isEmpty())
        <p class="text-muted text-center my-3">No budgets have been assigned yet.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="table-light">
                        <th>Category</th>
                        <th>Period</th>
                        <th>Budget (Rp)</th>
                        <th>Spent (Rp)</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($budgets as $b)
                        @php
                            $spent = $spending[$b->category_id]->total_spent ?? 0;
                            $percent = $b->amount > 0 ? round(($spent / $b->amount) * 100, 1) : 0;
                            $isOver = $spent > $b->amount;
                        @endphp
                        <tr>
                            <td>{{ $b->category_name }}</td>
                            <td>{{ ucfirst($b->period) }}</td>
                            <td>Rp {{ number_format($b->amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($spent, 0, ',', '.') }}</td>
                            <td style="width: 25%;">
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar {{ $isOver ? 'bg-danger' : 'bg-success' }}" style="width: {{ min($percent, 100) }}%;"></div>
                                </div>
                                <small class="text-muted">{{ $percent }}%</small>
                            </td>
                            <td>
                                @if($isOver)
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">
                                        <i class="bi bi-exclamation-triangle"></i> Over Budget
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">
                                        <i class="bi bi-check-circle"></i> On Track
                                    </span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    onclick="editBudget({{ $b->id }}, {{ $b->category_id }}, '{{ $b->period }}', {{ $b->amount }})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Edit Budget Modal -->
<div class="modal fade" id="editBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-card border-0">
            <form id="editBudgetForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title gradient-text fw-bold">Edit Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select id="edit_category_id" name="category_id" class="form-select rounded-pill shadow-sm" disabled>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Period</label>
                        <select id="edit_period" name="period" class="form-select rounded-pill shadow-sm" disabled>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (Rp)</label>
                        <input type="number" id="edit_amount" name="amount" class="form-control rounded-pill shadow-sm" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function editBudget(id, category_id, period, amount) {
    const form = document.getElementById('editBudgetForm');
    form.action = `/user/budgeting/${id}`;
    document.getElementById('edit_category_id').value = category_id;
    document.getElementById('edit_period').value = period;
    document.getElementById('edit_amount').value = amount;
    new bootstrap.Modal(document.getElementById('editBudgetModal')).show();
}
</script>
@endsection
