@extends('layouts.app')

@section('title', 'Manage Users')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}" class="active"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> All Transactions</a>
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
@endsection

@section('header', 'Manage Users')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Pending User Requests</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#promoteUserModal">
                <i class="bi bi-person-plus"></i> Add User Manually
            </button>
        </div>
        <div class="card-body">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                            <tr>
                                <td>{{ $req->email }}</td>
                                <td>{{ $req->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.approve.request', $req) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.deny.request', $req) }}" method="POST" class="d-inline">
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
            <h5>All Users</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Transactions</th>
                            <th>Last Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->is_online)
                                    <span class="status-online">● Online</span>
                                @else
                                    <span class="status-offline">● Offline</span>
                                @endif
                            </td>
                            <td>{{ $user->transactions_count }}</td>
                            <td>{{ $user->last_activity ? $user->last_activity->diffForHumans() : 'Never' }}</td>
                            <td>
                                <form action="{{ route('admin.delete.user', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure? This will permanently delete the user account and all associated data (transactions, activities)!')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Promote User Modal -->
    <div class="modal fade" id="promoteUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.promote.user') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">User Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection