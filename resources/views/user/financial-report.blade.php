@extends('layouts.app')

@section('title', 'Financial Report')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}" class="{{ request()->routeIs('user.transactions') ? 'active' : '' }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}" class="{{ request()->routeIs('user.reports') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.financial.report') }}" class="{{ request()->routeIs('user.financial.report') ? 'active' : '' }}"><i class="bi bi-trophy"></i> Financial Report</a>
    <a href="{{ route('user.news') }}" class="{{ request()->routeIs('user.news') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', 'Financial Report')
@section('subheader', 'See who saves the most, spends the most, and earns the most.')

@section('content')
<div class="glass-card p-4 rounded-3">
    <h5 class="fw-bold gradient-text mb-4"><i class="bi bi-trophy"></i> User Financial Leaderboard</h5>
    
    <div class="row g-4">
        <!-- Highest Income -->
        <div class="col-md-4">
            <div class="glass-card p-3 rounded-3 h-100">
                <h6 class="fw-bold text-success mb-3"><i class="bi bi-arrow-up-circle"></i> Highest Income</h6>
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th class="text-end">Total (IDR)</th></tr></thead>
                    <tbody>
                        @forelse($topIncome as $user)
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
        <div class="col-md-4">
            <div class="glass-card p-3 rounded-3 h-100">
                <h6 class="fw-bold text-danger mb-3"><i class="bi bi-arrow-down-circle"></i> Highest Expense</h6>
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th class="text-end">Total (IDR)</th></tr></thead>
                    <tbody>
                        @forelse($topExpense as $user)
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

        <!-- Highest Savings -->
        <div class="col-md-4">
            <div class="glass-card p-3 rounded-3 h-100">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-wallet2"></i> Highest Savings</h6>
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th class="text-end">Total (IDR)</th></tr></thead>
                    <tbody>
                        @forelse($topSavings as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td class="text-end">IDR {{ number_format($user->total_savings, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted">No data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Comparison Chart --}}
    <div class="mt-5">
        <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-bar-chart-line"></i> Comparison Chart</h6>
        <canvas id="financeChart" height="120"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const chartData = @json($chartData);
    console.log("Chart data:", chartData);

    if (!chartData || chartData.length === 0) {
        console.warn("No chart data found.");
        return;
    }

    const ctx = document.getElementById('financeChart');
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
                },
                {
                    label: 'Savings (IDR)',
                    data: chartData.map(d => d.savings),
                    backgroundColor: 'rgba(59,130,246,0.7)',
                },
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Top 3 Users by Income' }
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
