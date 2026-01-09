@extends('layouts.app')

@section('title', 'Manage Financial Report')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a>
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}" class="active"><i class="bi bi-trophy"></i> Financial Report</a>
    <a href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection

@section('header', 'Manage Financial Report')
@section('subheader', 'Monitor users’ income and expense performance.')

@section('content')
<div class="glass-card p-4 rounded-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-primary"><i class="bi bi-trophy"></i> Financial Report Overview</h5>
        <a href="{{ route('admin.financial.report') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-clockwise"></i> Refresh Data
        </a>
    </div>

    <div class="row g-4">
        <!-- Highest Income -->
        <div class="col-md-6">
            <div class="glass-card p-3 rounded-3 h-100">
                <h6 class="fw-bold text-success mb-3"><i class="bi bi-arrow-up-circle"></i> Highest Income</h6>
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th class="text-end">Total (IDR)</th></tr></thead>
                    <tbody>
                        @forelse($incomes as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td class="text-end">IDR {{ number_format($user->total_income, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted">No data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Highest Expense -->
        <div class="col-md-6">
            <div class="glass-card p-3 rounded-3 h-100">
                <h6 class="fw-bold text-danger mb-3"><i class="bi bi-arrow-down-circle"></i> Highest Expense</h6>
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th class="text-end">Total (IDR)</th></tr></thead>
                    <tbody>
                        @forelse($expenses as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td class="text-end">IDR {{ number_format($user->total_expense, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted">No data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Comparison Chart (Income vs Expense only) --}}
    <div class="mt-5">
        <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-bar-chart-line"></i> Comparison Chart</h6>
        <canvas id="financeChartAdmin" height="120"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const chartData = @json($chartData);

    if (!chartData || chartData.length === 0) {
        console.warn("No chart data found.");
        return;
    }

    const ctx = document.getElementById('financeChartAdmin');
    if (!ctx) {
        console.error("Canvas not found!");
        return;
    }

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.name),
            datasets: [
                {
                    label: 'Income (IDR)',
                    data: chartData.map(d => d.income),
                    backgroundColor: 'rgba(34,197,94,0.7)',
                },
                {
                    label: 'Expense (IDR)',
                    data: chartData.map(d => d.expense),
                    backgroundColor: 'rgba(239,68,68,0.7)',
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Top 3 Users: Income vs Expense' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'IDR ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
});
</script>
@endpush
