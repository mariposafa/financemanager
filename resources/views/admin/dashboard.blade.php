@extends('layouts.app')

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('transactionChart');
const monthlyData = @json($monthlyData);

const labels = monthlyData.map(d => 'Month ' + d.month);
const incomeData = monthlyData.map(d => d.income);
const expenseData = monthlyData.map(d => d.expense);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Income',
            data: incomeData,
            backgroundColor: 'rgba(40, 167, 69, 0.5)',
        }, {
            label: 'Expense',
            data: expenseData,
            backgroundColor: 'rgba(220, 53, 69, 0.5)',
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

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
            <h5>Monthly Transaction Summary (Current Year)</h5>
        </div>
        <div class="card-body">
            <canvas id="transactionChart"></canvas>
        </div>
    </div>
@endsection

