@extends('layouts.app')

@section('title', 'User Dashboard')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}"><i class="bi bi-receipt"></i> My Transactions</a>
@endsection

@section('header', 'User Dashboard')

@section('content')
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="glass-card rounded-3 p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-arrow-up-circle text-white fs-4"></i>
                    </div>
                    <div class="text-end">
                        <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                            <span class="shrink-0">Rp</span>
                            <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block">{{ number_format($totalIncome, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Total Income</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <i class="bi bi-trending-up me-1"></i>
                        Revenue
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="glass-card rounded-3 p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <i class="bi bi-arrow-down-circle text-white fs-4"></i>
                    </div>
                    <div class="text-end">
                        <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                            <span class="shrink-0">Rp</span>
                            <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block">{{ number_format($totalExpense, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Total Expense</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                        <i class="bi bi-trending-down me-1"></i>
                        Spending
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="glass-card rounded-3 p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #3b82f6, #1e40af);">
                        <i class="bi bi-wallet2 text-white fs-4"></i>
                    </div>
                    <div class="text-end">
                        <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                            <span class="shrink-0">Rp</span>
                            <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block">{{ number_format($balance, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Total Balance</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <i class="bi bi-graph-up me-1"></i>
                        Balance
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="glass-card rounded-3 p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                        <i class="bi bi-receipt text-white fs-4"></i>
                    </div>
                    <div class="text-end">
                        <h3 class="fw-bold mb-0 text-dark">{{ $transactionCount }}</h3>
                        <small class="text-muted">Transactions</small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 rounded-pill">
                        <i class="bi bi-graph-up me-1"></i>
                        Activity
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3 mt-4 mb-4 p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between w-100 mb-3">
            <div><h5 class="fw-bold mb-0 gradient-text">Quick Actions</h5></div>
            <div>
                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addTransactionModal"><i class="bi bi-plus-circle"></i> Add Transaction</button>
                <a href="{{ route('user.transactions') }}" class="btn btn-outline-primary"><i class="bi bi-list"></i> View All Transactions</a>
            </div>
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

    <div class="glass-card rounded-3 p-4 mt-4">
        <div class="p-4 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                <div>
                    <h5 class="fw-bold mb-1 gradient-text">Income vs Expense Analytics</h5>
                    <p class="text-muted mb-0">Track your income and expense for different time periods.</p>
                </div>
                <div class="d-flex gap-3 mt-3 mt-md-0">
                    <label class="form-label small text-muted mb-1">Time Period</label>
                    <select id="periodSelect" class="form-select form-select-sm border-0 shadow-sm" style="min-width:200px;">
                        <option value="1m">1 Month</option>
                        <option value="3m">3 Months</option>
                        <option value="6m">6 Months</option>
                        <option value="1y">1 Year</option>
                        <option value="3y">3 Years</option>
                        <option value="5y">5 Years</option>
                        <option value="10y">10 Years</option>
                        <option value="all">All Time</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="p-4">
            <div class="position-relative">
                <canvas id="transactionChart" style="max-height: 400px;"></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chartInstance;
const ctx = document.getElementById('transactionChart');

function renderChart(labels, income, expense) {
    if (chartInstance) chartInstance.destroy();
    chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Income',
                data: income,
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                borderColor: 'rgba(34, 197, 94, 0.8)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(34, 197, 94, 1)',
                pointBorderColor: 'rgba(255, 255, 255, 1)',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: 'rgba(34, 197, 94, 1)',
                pointHoverBorderColor: 'rgba(255, 255, 255, 1)',
                pointHoverBorderWidth: 4,
                shadowOffsetX: 0,
                shadowOffsetY: 4,
                shadowBlur: 8,
                shadowColor: 'rgba(34, 197, 94, 0.3)'
            }, {
                label: 'Expense',
                data: expense,
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                borderColor: 'rgba(239, 68, 68, 0.8)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(239, 68, 68, 1)',
                pointBorderColor: 'rgba(255, 255, 255, 1)',
                pointBorderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: 'rgba(239, 68, 68, 1)',
                pointHoverBorderColor: 'rgba(255, 255, 255, 1)',
                pointHoverBorderWidth: 4,
                shadowOffsetX: 0,
                shadowOffsetY: 4,
                shadowBlur: 8,
                shadowColor: 'rgba(239, 68, 68, 0.3)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            family: 'Inter',
                            size: 14,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        title: function(items) {
                            if (items.length > 0) {
                                let label = items[0].label;
                                if(label && label.length === 10) { // If YYYY-MM-DD format
                                    return new Date(label).toLocaleDateString('en-GB', {year: 'numeric', month: 'long', day: 'numeric'});
                                }
                                return label || 'Date';
                            }
                            return 'Date';
                        },
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    },
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#1f2937',
                    bodyColor: '#374151',
                    borderColor: 'rgba(59, 130, 246, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 12,
                    displayColors: true,
                    padding: 12,
                    titleFont: {
                        family: 'Inter',
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        color: '#6b7280',
                        callback: function(val, idx, ticks) {
                            let label = labels[idx];
                            if(label && label.length === 10) {
                                return new Date(label).toLocaleDateString('en-GB', {year:'2-digit', month:'short', day:'numeric'});
                            }
                            return label;
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(59, 130, 246, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        color: '#6b7280',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            elements: {
                bar: {
                    borderSkipped: false
                }
            }
        }
    });
}

async function loadData() {
    try {
        const periodSelect = document.getElementById('periodSelect');
        const params = new URLSearchParams({
            period: periodSelect.value
        });
        const res = await fetch(`{{ route('user.analytics') }}?` + params.toString());
        
        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }
        
        const json = await res.json();
        console.log('Analytics data:', json); // Debug log
        
        // Ensure we have data to display
        if (json.labels && json.labels.length > 0) {
            renderChart(json.labels, json.income, json.expense);
        } else {
            // Show empty chart with message
            renderChart(['No Data'], [0], [0]);
        }
    } catch (error) {
        console.error('Error loading chart data:', error);
        // Show error state
        renderChart(['Error'], [0], [0]);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit for the canvas to be ready
    setTimeout(() => {
        loadData();
        document.getElementById('periodSelect').addEventListener('change', loadData);
    }, 100);
});
</script>

<style>
.glass-card h3 {
    font-size: clamp(1.1rem, 5vw, 1.5rem);
    word-break: break-word;
    line-height: 1.2;
}

.glass-card .text-end {
    max-width: 100%;
    overflow: hidden;
}

.glass-card small {
    display: block;
    word-wrap: break-word;
}

@media (max-width: 768px) {
    .glass-card h3 {
        font-size: 1rem;
    }
}
</style>
@endsection