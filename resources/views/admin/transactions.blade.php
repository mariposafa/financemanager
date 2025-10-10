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
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Filter by User</label>
                    <select name="user_id" class="form-select">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $trans)
                        <tr>
                            <td>{{ $trans->user->name }}</td>
                            <td>{{ $trans->date->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge bg-{{ $trans->type == 'income' ? 'success' : 'danger' }}">
                                    {{ ucfirst($trans->type) }}
                                </span>
                            </td>
                            <td>{{ $trans->category }}</td>
                            <td>Rp {{ number_format($trans->amount, 0, ',', '.') }}</td>
                            <td>{{ $trans->notes }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection