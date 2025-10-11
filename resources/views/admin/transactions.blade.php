@extends('layouts.app')

@section('title', 'All Transactions')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}" class="active"><i class="bi bi-receipt"></i> All Transactions</a>
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
@endsection

@section('header', 'All Transactions')

@section('content')
    <div class="glass-card rounded-3 mb-4">
        <div class="p-4 border-bottom border-light">
            <div>
                <h5 class="fw-bold mb-1 gradient-text">Transaction Filters</h5>
                <p class="text-muted mb-0">Filter transactions by user and other criteria</p>
            </div>
        </div>
        <div class="p-4">
            <form method="GET" class="row g-3">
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
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-funnel"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="glass-card rounded-3">
        <div class="p-4 border-bottom border-light">
            <div>
                <h5 class="fw-bold mb-1 gradient-text">All Transactions</h5>
                <p class="text-muted mb-0">View and manage all financial transactions</p>
            </div>
        </div>
        <div class="p-4">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="border-0">
                            <th class="border-0 text-muted fw-semibold">User</th>
                            <th class="border-0 text-muted fw-semibold">Date</th>
                            <th class="border-0 text-muted fw-semibold">Type</th>
                            <th class="border-0 text-muted fw-semibold">Category</th>
                            <th class="border-0 text-muted fw-semibold">Amount</th>
                            <th class="border-0 text-muted fw-semibold">Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $trans)
                        <tr class="border-0">
                            <td class="border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 rounded-circle bg-primary bg-opacity-10 me-3">
                                        <i class="bi bi-person text-primary"></i>
                                    </div>
                                    <span class="fw-medium">{{ $trans->user->name }}</span>
                                </div>
                            </td>
                            <td class="border-0 py-3 text-muted">{{ $trans->date->format('M d, Y') }}</td>
                            <td class="border-0 py-3">
                                @if($trans->type == 'income')
                                    <span class="badge bg-success bg-opacity-10 text-success d-flex align-items-center gap-1" style="width: fit-content;">
                                        <i class="bi bi-arrow-up-circle"></i>
                                        Income
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger d-flex align-items-center gap-1" style="width: fit-content;">
                                        <i class="bi bi-arrow-down-circle"></i>
                                        Expense
                                    </span>
                                @endif
                            </td>
                            <td class="border-0 py-3">
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                    {{ $trans->category }}
                                </span>
                            </td>
                            <td class="border-0 py-3 fw-semibold">
                                @if($trans->type == 'income')
                                    <span class="text-success">+Rp {{ number_format($trans->amount, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-danger">-Rp {{ number_format($trans->amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="border-0 py-3 text-muted">{{ $trans->notes ?: '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
@endsection