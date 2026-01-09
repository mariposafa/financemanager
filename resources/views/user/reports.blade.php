@extends('layouts.app')

@section('title', 'Reports')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}" class="{{ request()->routeIs('user.transactions') ? 'active' : '' }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}" class="{{ request()->routeIs('user.reports') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.news') }}" class="{{ request()->routeIs('user.news') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', 'Reports & Insights')
@section('subheader', "Understand where your money flows and where it grows.")

@section('content')
<div class="glass-card rounded-3 p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <h5 class="fw-bold gradient-text mb-0">
            <i class="bi bi-bar-chart-line me-2"></i> Transaction Summary
        </h5>
        <form id="reportFilterForm" class="d-flex align-items-center gap-2">
            <select id="reportPeriod" name="period" class="form-select rounded-pill shadow-sm border-0 bg-primary bg-opacity-10" style="width: 180px;">
                <option value="this_year" selected>This Year</option>
                <option value="last_year">Last Year</option>
                <option value="custom">Custom Range</option>
            </select>
            <div id="customDateInputs" class="d-none d-flex gap-2 align-items-center">
                <input type="date" id="startDate" class="form-control form-control-sm rounded-pill">
                <input type="date" id="endDate" class="form-control form-control-sm rounded-pill">
                <button type="button" id="applyCustomRange" class="btn btn-sm btn-primary rounded-pill">Apply</button>
            </div>
        </form>
    </div>

    <div style="height: 350px;">
        <canvas id="monthlyChart"></canvas>
    </div>
</div>


<div class="row">
    <!-- Expense Breakdown -->
    <div class="col-md-6">
        <div class="glass-card rounded-3 p-4 mb-4">
            <h5 class="fw-bold gradient-text mb-3">
                <i class="bi bi-pie-chart me-2"></i> Expense Breakdown
            </h5>
            <div style="height: 300px;">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Income Breakdown -->
    <div class="col-md-6">
        <div class="glass-card rounded-3 p-4 mb-4">
            <h5 class="fw-bold gradient-text mb-3">
                <i class="bi bi-pie-chart-fill me-2"></i> Income Breakdown
            </h5>
            <div style="height: 300px;">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ====== Prepare initial data from backend ======
    const monthlyLabels = @json($monthly->pluck('month'));
    const monthlyIncome = @json($monthly->pluck('income'));
    const monthlyExpense = @json($monthly->pluck('expense'));
    const expenseLabels = @json($expenseBreakdown->pluck('category'));
    const expenseData = @json($expenseBreakdown->pluck('total'));
    const incomeLabels = @json($incomeBreakdown->pluck('category'));
    const incomeData = @json($incomeBreakdown->pluck('total'));

    // ====== Monthly Chart (Bar) ======
    const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
    const monthlyChart = new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [
                { label: 'Income', data: monthlyIncome, backgroundColor: 'rgba(16,185,129,0.7)', borderRadius: 6 },
                { label: 'Expense', data: monthlyExpense, backgroundColor: 'rgba(239,68,68,0.7)', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                x: { title: { display: true, text: 'Month' }, grid: { display: false } },
                y: {
                    title: { display: true, text: 'Amount (Rp)' },
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
                }
            }
        }
    });

    // ====== Expense Breakdown (Pie) ======
    new Chart(document.getElementById('expenseChart'), {
        type: 'pie',
        data: {
            labels: expenseLabels,
            datasets: [{
                data: expenseData,
                backgroundColor: [
                    '#ef4444', '#f97316', '#facc15', '#10b981', '#3b82f6',
                    '#8b5cf6', '#ec4899', '#14b8a6', '#6366f1', '#a855f7'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#374151', font: { size: 12 } } }
            }
        }
    });

    // ====== Income Breakdown (Pie) ======
    new Chart(document.getElementById('incomeChart'), {
        type: 'pie',
        data: {
            labels: incomeLabels,
            datasets: [{
                data: incomeData,
                backgroundColor: [
                    '#10b981', '#34d399', '#6ee7b7', '#22c55e', '#86efac',
                    '#3b82f6', '#2563eb', '#60a5fa', '#a5b4fc', '#c084fc'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#374151', font: { size: 12 } } }
            }
        }
    });

    // ====== Filter Dropdown Logic ======
    const periodSelect = document.getElementById('reportPeriod');
    const customInputs = document.getElementById('customDateInputs');
    const applyButton = document.getElementById('applyCustomRange');

    periodSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customInputs.classList.remove('d-none');
        } else {
            customInputs.classList.add('d-none');
            fetchFilteredData(this.value);
        }
    });

    applyButton.addEventListener('click', function() {
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;
        if (!start || !end) return alert("Please select both start and end dates.");
        fetchFilteredData('custom', start, end);
    });

    function fetchFilteredData(period, start = null, end = null) {
        let url = `/user/reports/data?period=${period}`;
        if (start && end) {
            url += `&start=${start}&end=${end}`;
        }

        fetch(url)
            .then(res => {
                if (!res.ok) throw new Error("Failed to fetch data");
                return res.json();
            })
            .then(data => {
                // Update monthly chart
                if (window.monthlyChart) {
                    monthlyChart.data.labels = data.labels;
                    monthlyChart.data.datasets[0].data = data.income;
                    monthlyChart.data.datasets[1].data = data.expense;
                    monthlyChart.update();
                }
            })
            .catch(err => console.error("Error fetching filtered data:", err));
    }

});
</script>
@endsection
