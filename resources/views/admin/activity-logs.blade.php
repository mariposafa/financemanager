@extends('layouts.app')

@section('title', 'User Activity Logs')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a>
    <a href="{{ route('admin.activity.logs') }}" class="{{ request()->routeIs('admin.activity.logs') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Manage Financial Report</a>
    <a href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection
@section('header', 'User Activity Logs')

@section('content')
    <div class="glass-card rounded-3">
        <div class="p-4 border-bottom border-light">
            <div>
                <h5 class="fw-bold mb-1 gradient-text">User Activity Logs</h5>
                <p class="text-muted mb-0">Monitor user activities and system events</p>
            </div>
        </div>
        <div class="p-4">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="border-0">
                            <th class="border-0 text-muted fw-semibold">User</th>
                            <th class="border-0 text-muted fw-semibold">Action</th>
                            <th class="border-0 text-muted fw-semibold">Description</th>
                            <th class="border-0 text-muted fw-semibold">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr class="border-0">
                            <td class="border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 rounded-circle bg-primary bg-opacity-10 me-3">
                                        <i class="bi bi-person text-primary"></i>
                                    </div>
                                    <span class="fw-medium">{{ $log->user->name }}</span>
                                </div>
                            </td>
                            <td class="border-0 py-3">
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="border-0 py-3 text-muted">{{ $log->description }}</td>
                            <td class="border-0 py-3 text-muted">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
@endsection