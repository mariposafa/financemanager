@extends('layouts.app')

@section('title', 'Manage Users')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a> 
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Manage Financial Report</a> 
    <a href="{{ route('admin.news.index') }}"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection

@section('header', 'Manage Users')

@section('content')
    <div class="glass-card rounded-3 mb-4">
        <div class="p-4 border-bottom border-light">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1 gradient-text">Pending User Requests</h5>
                    <p class="text-muted mb-0">Review and approve new user registrations</p>
                </div>
                <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#promoteUserModal">
                    <i class="bi bi-person-plus"></i> 
                    <span>Add User Manually</span>
                </button>
            </div>
        </div>
        <div class="p-4">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="border-0">
                                <th class="border-0 text-muted fw-semibold">Email</th>
                                <th class="border-0 text-muted fw-semibold">Date</th>
                                <th class="border-0 text-muted fw-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                            <tr class="border-0">
                                <td class="border-0 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 rounded-circle bg-primary bg-opacity-10 me-3">
                                            <i class="bi bi-envelope text-primary"></i>
                                        </div>
                                        <span class="fw-medium">{{ $req->email }}</span>
                                    </div>
                                </td>
                                <td class="border-0 py-3 text-muted">{{ $req->created_at->format('M d, Y H:i') }}</td>
                                <td class="border-0 py-3">
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('admin.approve.request', $req) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success d-flex align-items-center gap-1">
                                                <i class="bi bi-check-lg"></i>
                                                <span>Approve</span>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.deny.request', $req) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                                <i class="bi bi-x-lg"></i>
                                                <span>Deny</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="p-4 rounded-circle bg-light d-inline-block mb-3">
                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                    </div>
                    <h6 class="text-muted">No pending requests</h6>
                    <p class="text-muted small">All user requests have been processed</p>
                </div>
            @endif
        </div>
    </div>

    <div class="glass-card rounded-3">
        <div class="p-4 border-bottom border-light">
            <div>
                <h5 class="fw-bold mb-1 gradient-text">All Users</h5>
                <p class="text-muted mb-0">Manage and monitor all registered users</p>
            </div>
        </div>
        <div class="p-4">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="border-0">
                            <th class="border-0 text-muted fw-semibold">User</th>
                            <th class="border-0 text-muted fw-semibold">Status</th>
                            <th class="border-0 text-muted fw-semibold">Transactions</th>
                            <th class="border-0 text-muted fw-semibold">Last Activity</th>
                            <th class="border-0 text-muted fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-0">
                            <td class="border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 rounded-circle bg-primary bg-opacity-10 me-3">
                                        <i class="bi bi-person text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="border-0 py-3">
                                @if($user->is_online && $user->last_activity && \Carbon\Carbon::parse($user->last_activity)->gt(\Carbon\Carbon::now()->subHours(3)))
                                    <span class="badge bg-success bg-opacity-10 text-success d-flex align-items-center gap-1" style="width: fit-content;">
                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        Online
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary d-flex align-items-center gap-1" style="width: fit-content;">
                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        Offline
                                    </span>
                                @endif
                            </td>
                            <td class="border-0 py-3">
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                    {{ $user->transactions_count }} transactions
                                </span>
                            </td>
                            <td class="border-0 py-3 text-muted">
                                {{ $user->last_activity ? $user->last_activity->diffForHumans() : 'Never' }}
                            </td>
                            <td class="border-0 py-3">
                                <form action="{{ route('admin.delete.user', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure? This will permanently delete the user account and all associated data (transactions, activities)!')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                        <i class="bi bi-trash"></i>
                                        <span>Delete</span>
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
            <div class="modal-content glass-card border-0">
                <form action="{{ route('admin.promote.user') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 p-4">
                        <div>
                            <h5 class="modal-title fw-bold gradient-text">Add New User</h5>
                            <p class="text-muted small mb-0">Manually add a user to the system</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">User Email</label>
                            <input type="email" name="email" class="form-control border-0 shadow-sm" placeholder="Enter user email address" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="bi bi-person-plus"></i>
                            <span>Add User</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection