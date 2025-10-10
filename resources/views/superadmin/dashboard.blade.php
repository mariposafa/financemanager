@extends('layouts.app')

@section('title', 'SuperAdmin Dashboard')

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('superadmin.admins') }}"><i class="bi bi-people"></i> Manage Admins</a>
    <a href="{{ route('superadmin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
@endsection

@section('header', 'SuperAdmin Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Admins</h5>
                    <h2>{{ $adminCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2>{{ $userCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending Requests</h5>
                    <h2>{{ $pendingRequests }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Quick Actions</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#promoteAdminModal">
                <i class="bi bi-person-plus"></i> Promote User to Admin
            </button>
        </div>
    </div>

    <!-- Promote Admin Modal -->
    <div class="modal fade" id="promoteAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('superadmin.promote.admin') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Promote to Admin</h5>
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
                        <button type="submit" class="btn btn-primary">Promote</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection