@extends('layouts.app')

@section('title', 'User Dashboard')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}" class="{{ request()->routeIs('user.transactions') ? 'active' : '' }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}" class="{{ request()->routeIs('user.reports') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.news') }}" class="{{ request()->routeIs('user.news') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', ' User Dashboard')
@section('subheader', "Welcome back! Here's what's happening with your finances.")

@section('content')
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="glass-card rounded-3 p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-arrow-up-circle text-white fs-4"></i>
                    </div>
                    <div class="text-end" style="position: relative;">
                        <div class="amount-display">
                            <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                                <span class="shrink-0">Rp</span>
                                <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block" id="totalIncomeDisplay"></span>
                            </h3>
                            <div class="amount-tooltip">
                                <span class="amount-label">Full Amount</span>
                                <span class="amount-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                            </div>
                        </div>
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
                    <div class="text-end" style="position: relative;">
                        <div class="amount-display">
                            <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                                <span class="shrink-0">Rp</span>
                                <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block" id="totalExpenseDisplay"></span>
                            </h3>
                            <div class="amount-tooltip">
                                <span class="amount-label">Full Amount</span>
                                <span class="amount-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                            </div>
                        </div>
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
                    <div class="text-end" style="position: relative;">
                        <div class="amount-display">
                            <h3 class="flex items-center gap-x-2 mb-0 font-bold text-gray-900 text-lg sm:text-xl lg:text-2xl">
                                <span class="shrink-0">Rp</span>
                                <span class="flex-1 min-w-0 truncate whitespace-nowrap overflow-hidden block" id="totalBalanceDisplay"></span>
                            </h3>
                            <div class="amount-tooltip">
                                <span class="amount-label">Full Amount</span>
                                <span class="amount-value">Rp {{ number_format($balance, 0, ',', '.') }}</span>
                            </div>
                        </div>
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
                    <span class="badge px-3 py-2 rounded-pill fw-semibold text-purple" 
                        style="background-color: rgba(139, 92, 246, 0.1);">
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
                            <select name="category_id" id="categorySelect" class="form-select" required>
                                <option value="">Select a category</option>
                                @foreach($incomeCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="income">{{ $cat->name }}</option>
                                @endforeach
                                @foreach($expenseCategories as $cat)
                                    <option value="{{ $cat->id }}" data-type="expense">{{ $cat->name }}</option>
                                @endforeach
                            </select>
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
            <div class="position-relative" style="height: 300px;">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>
    {{-- 🔹 Recent News (Horizontal Style) --}}
<div class="glass-card rounded-3 p-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold gradient-text mb-0">
            <i class="bi bi-newspaper"></i> Recent News
        </h5>
        <a href="{{ route('user.news') }}" class="text-decoration-none text-primary small fw-semibold">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    @forelse($latestNews as $news)
        <div class="d-flex flex-column flex-md-row align-items-start border-bottom py-3 mb-3">
            @if($news->image)
             <img src="{{ asset('storage/news_images/' . basename($news->image)) }}" 
             alt="{{ $news->title }}"
             class="rounded shadow-sm me-md-3 mb-3 mb-md-0"
             style="width: 180px; height: 120px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded me-md-3 mb-3 mb-md-0"
                     style="width: 180px; height: 120px;">
                    <i class="bi bi-image text-muted fs-3"></i>
                </div>
            @endif

            <div class="flex-grow-1">
                <h6 class="fw-bold mb-1 text-dark">{{ $news->title }}</h6>
                <p class="text-muted small mb-1">
                    <i class="bi bi-calendar-event"></i>
                    {{ $news->created_at->translatedFormat('d F Y') }}
                </p>
                <p class="text-secondary small mb-2">{{ Str::limit(strip_tags($news->content), 130) }}</p>
                <a href="{{ route('user.news.show', $news->id) }}" class="btn btn-outline-primary btn-sm">
                    Read More
                </a>

            </div>
        </div>
    @empty
        <p class="text-muted text-center mb-0">No Recent News Available.</p>
    @endforelse
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function formatNumber(num) {
    if (num >= 1000000000000) {
        return (num / 1000000000000).toFixed(2) + ' T';
    } else if (num >= 1000000000) {
        return (num / 1000000000).toFixed(2) + ' B';
    } else if (num >= 1000000) {
        return (num / 1000000).toFixed(2) + ' M';
    }
    return num.toLocaleString('id-ID');
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('select[name="type"]');
    const categorySelect = document.getElementById('categorySelect');

    function filterCategories() {
        const selectedType = typeSelect.value;
        for (const option of categorySelect.options) {
            if (!option.value) continue; // skip placeholder
            option.style.display = (option.dataset.type === selectedType) ? 'block' : 'none';
        }
        categorySelect.value = ''; // reset selected category
    }

    typeSelect.addEventListener('change', filterCategories);
    filterCategories(); // run on load
});
</script>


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
    // Format and display amounts
    const totalIncome = {{ $totalIncome }};
    const totalExpense = {{ $totalExpense }};
    const totalBalance = {{ $balance }};
    document.getElementById('totalIncomeDisplay').textContent = formatNumber(totalIncome);
    document.getElementById('totalExpenseDisplay').textContent = formatNumber(totalExpense);
    document.getElementById('totalBalanceDisplay').textContent = formatNumber(totalBalance);
    
    // Wait a bit for the canvas to be ready
    setTimeout(() => {
        loadData();
        document.getElementById('periodSelect').addEventListener('change', loadData);
    }, 100);
});
</script>

<style>
.glass-card {
    position: relative;
    overflow: visible !important;
}

.glass-card h3 {
    font-size: clamp(1.1rem, 5vw, 1.5rem);
    word-break: break-word;
    line-height: 1.2;
}

.glass-card .text-end {
    max-width: 100%;
    overflow: visible !important;
}

.glass-card small {
    display: block;
    word-wrap: break-word;
}

.amount-display {
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.amount-display:hover {
    transform: translateY(-2px);
}

.amount-tooltip {
    position: absolute;
    bottom: 100%;
    right: 0;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 0.95rem;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    pointer-events: none;
    z-index: 1000;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
    margin-bottom: 8px;
}

.amount-tooltip::before {
    content: '';
    position: absolute;
    top: 100%;
    right: 20px;
    border: 8px solid transparent;
    border-top-color: #0f172a;
}

.amount-tooltip::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    padding: 1px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.05));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
}

.amount-display:hover .amount-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.amount-label {
    display: block;
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.amount-value {
    display: block;
    font-weight: 700;
    font-size: 1.1rem;
    background: linear-gradient(135deg, #60a5fa, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

@media (max-width: 768px) {
    .glass-card h3 {
        font-size: 1rem;
    }
    
    .amount-tooltip {
        font-size: 0.85rem;
        padding: 10px 16px;
    }
}
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function formatNumber(num) {
    if (num >= 1000000000000) {
        return (num / 1000000000000).toFixed(2) + ' T';
    } else if (num >= 1000000000) {
        return (num / 1000000000).toFixed(2) + ' B';
    } else if (num >= 1000000) {
        return (num / 1000000).toFixed(2) + ' M';
    }
    return num.toLocaleString('id-ID');
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('select[name="type"]');
    const categorySelect = document.getElementById('categorySelect');

    function filterCategories() {
        const selectedType = typeSelect.value;
        for (const option of categorySelect.options) {
            if (!option.value) continue; // skip placeholder
            option.style.display = (option.dataset.type === selectedType) ? 'block' : 'none';
        }
        categorySelect.value = ''; // reset selected category
    }

    typeSelect.addEventListener('change', filterCategories);
    filterCategories(); // run on load
});
</script>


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
    // Format and display amounts
    const totalIncome = {{ $totalIncome }};
    const totalExpense = {{ $totalExpense }};
    const totalBalance = {{ $balance }};
    document.getElementById('totalIncomeDisplay').textContent = formatNumber(totalIncome);
    document.getElementById('totalExpenseDisplay').textContent = formatNumber(totalExpense);
    document.getElementById('totalBalanceDisplay').textContent = formatNumber(totalBalance);
    
    // Wait a bit for the canvas to be ready
    setTimeout(() => {
        loadData();
        document.getElementById('periodSelect').addEventListener('change', loadData);
    }, 100);
});
</script>

<style>
.glass-card {
    position: relative;
    overflow: visible !important;
}

.glass-card h3 {
    font-size: clamp(1.1rem, 5vw, 1.5rem);
    word-break: break-word;
    line-height: 1.2;
}

.glass-card .text-end {
    max-width: 100%;
    overflow: visible !important;
}

.glass-card small {
    display: block;
    word-wrap: break-word;
}

.amount-display {
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.amount-display:hover {
    transform: translateY(-2px);
}

.amount-tooltip {
    position: absolute;
    bottom: 100%;
    right: 0;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: white;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 0.95rem;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    pointer-events: none;
    z-index: 1000;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
    margin-bottom: 8px;
}

.amount-tooltip::before {
    content: '';
    position: absolute;
    top: 100%;
    right: 20px;
    border: 8px solid transparent;
    border-top-color: #0f172a;
}

.amount-tooltip::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    padding: 1px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.05));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
}

.amount-display:hover .amount-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.amount-label {
    display: block;
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.amount-value {
    display: block;
    font-weight: 700;
    font-size: 1.1rem;
    background: linear-gradient(135deg, #60a5fa, #c084fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

@media (max-width: 768px) {
    .glass-card h3 {
        font-size: 1rem;
    }
    
    .amount-tooltip {
        font-size: 0.85rem;
        padding: 10px 16px;
    }
}
</style>
@endsection