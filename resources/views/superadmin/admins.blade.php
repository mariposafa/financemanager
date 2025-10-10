@extends('layouts.app')

@section('title', 'Manage Admins')

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('superadmin.admins') }}" class="active"><i class="bi bi-people"></i> Manage Admins</a>
    <a href="{{ route('superadmin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
@endsection

@section('header', 'Manage Admins')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5>Pending Admin Requests</h5>
        </div>
        <div class="card-body">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Requested By</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                            <tr>
                                <td>{{ $req->email }}</td>
                                <td>{{ $req->requester->email ?? 'N/A' }}</td>
                                <td>{{ $req->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <form action="{{ route('superadmin.approve.request', $req) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('superadmin.deny.request', $req) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">Deny</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No pending requests</p>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Current Admins</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Activity Count</th>
                            <th>Last Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                @if($admin->is_online)
                                    <span class="status-online">● Online</span>
                                @else
                                    <span class="status-offline">● Offline</span>
                                @endif
                            </td>
                            <td>{{ $admin->activity_logs_count }}</td>
                            <td>{{ $admin->last_activity ? $admin->last_activity->diffForHumans() : 'Never' }}</td>
                            <td>
                                <form action="{{ route('superadmin.demote.admin', $admin) }}" method="POST" class="d-inline" onsubmit="return confirm('Demote this admin to user?')">
                                    @csrf
                                    <button class="btn btn-sm btn-warning">Demote</button>
                                </form>
                                <form action="{{ route('superadmin.delete.admin', $admin) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure? This will permanently delete the admin account and all associated data!')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection