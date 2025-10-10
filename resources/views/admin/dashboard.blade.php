@extends('layouts.app')

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chartInstance;
const ctx = document.getElementById('transactionChart');

function renderChart(labels, income, expense) {
    if (chartInstance) chartInstance.destroy();
    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Income',
                data: income,
                backgroundColor: 'rgba(40, 167, 69, 0.5)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }, {
                label: 'Expense',
                data: expense,
                backgroundColor: 'rgba(220, 53, 69, 0.5)',
                borderColor: 'rgba(220, 53, 69, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } },
            plugins: { legend: { position: 'bottom' } }
        }
    });
}

async function loadData() {
    const userSelect = document.getElementById('userSelect');
    const periodSelect = document.getElementById('periodSelect');
    const params = new URLSearchParams({
        user_id: userSelect.value,
        period: periodSelect.value
    });
    const res = await fetch(`{{ route('admin.analytics') }}?` + params.toString());
    const json = await res.json();
    renderChart(json.labels, json.income, json.expense);
}

document.addEventListener('DOMContentLoaded', () => {
    // initial load
    loadData().catch(() => {});
    document.getElementById('userSelect').addEventListener('change', loadData);
    document.getElementById('periodSelect').addEventListener('change', loadData);
});
</script>
@endsection

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> All Transactions</a>
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
@endsection

@section('header', 'Admin Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Users</h6>
                    <h3>{{ $userCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Total Income</h6>
                    <h3>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6 class="card-title">Total Expense</h6>
                    <h3>Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6 class="card-title">Transactions</h6>
                    <h3>{{ $transactionCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                <h5 class="mb-2 mb-md-0">Income vs Expense</h5>
                <div class="d-flex gap-2">
                    <select id="userSelect" class="form-select form-select-sm">
                        <option value="all">All Users</option>
@foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
@endforeach
                    </select>
                    <select id="periodSelect" class="form-select form-select-sm">
                        <option value="1m">1 Month</option>
                        <option value="3m">3 Months</option>
                        <option value="6m">6 Months</option>
                        <option value="1y" selected>1 Year</option>
                        <option value="3y">3 Years</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body">
            <canvas id="transactionChart"></canvas>
        </div>
    </div>
@endsection

