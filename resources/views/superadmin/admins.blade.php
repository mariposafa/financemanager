@extends('layouts.superadmin')

@section('title', 'Manage Admins')

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" 
       class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-purple-700 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.dashboard') ? 'bg-purple-600 shadow-lg' : '' }}">
        <i class="bi bi-speedometer2 text-lg"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('superadmin.admins') }}" 
       class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-purple-700 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.admins') ? 'bg-purple-600 shadow-lg' : '' }}">
        <i class="bi bi-people text-lg"></i>
        <span>Manage Admins</span>
    </a>

    <a href="{{ route('superadmin.activity.logs') }}" 
       class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-purple-700 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.activity.logs') ? 'bg-purple-600 shadow-lg' : '' }}">
        <i class="bi bi-clock-history text-lg"></i>
        <span>Activity Logs</span>
    </a>

    <div class="px-3 mt-4">
        <hr class="text-white opacity-25">
        <form action="{{ route('logout.confirm') }}">
            @csrf
            <button type="submit" 
                    class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>


@endsection

@section('header', 'Manage Admins')

@section('content')
    <!-- Pending Admin Requests -->
    <div class="glass-effect rounded-2xl p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-soft-gray-800">Pending Admin Requests</h3>
            <div class="flex items-center space-x-2 text-sm text-soft-gray-600">
                <i class="bi bi-hourglass-split"></i>
                <span>Requests awaiting approval</span>
            </div>
        </div>

        @if($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-soft-gray-700">
                    <thead>
                        <tr class="border-b border-purple-900/20 text-purple-300 uppercase text-xs tracking-wider">
                            <th class="text-left py-3 px-4">Email</th>
                            <th class="text-left py-3 px-4">Requested By</th>
                            <th class="text-left py-3 px-4">Date</th>
                            <th class="text-left py-3 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                            <tr class="border-b border-purple-900/10 hover:bg-purple-900/10 transition-all duration-300">
                                <td class="py-4 px-4">{{ $req->email }}</td>
                                <td class="py-4 px-4">{{ $req->requester->email ?? 'N/A' }}</td>
                                <td class="py-4 px-4">{{ $req->created_at->format('M d, Y H:i') }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <form action="{{ route('superadmin.approve.request', $req) }}" method="POST">
                                            @csrf
                                            <button class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-all duration-300 text-sm">
                                                <i class="bi bi-check-lg mr-1"></i>Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('superadmin.deny.request', $req) }}" method="POST">
                                            @csrf
                                            <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all duration-300 text-sm">
                                                <i class="bi bi-x-lg mr-1"></i>Deny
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
            <div class="text-center py-12">
                <i class="bi bi-check-circle text-4xl text-green-400 mb-4"></i>
                <p class="text-soft-gray-400">No pending requests</p>
            </div>
        @endif
    </div>

    <!-- Add Admin Button -->
    <div class="flex justify-end mb-6">
        <button 
            class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-500 hover:from-indigo-500 hover:to-purple-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg border border-white/10"
            data-bs-toggle="modal" 
            data-bs-target="#addAdminModal">
            <i class="bi bi-person-plus"></i>
            <span>Add Admin Manually</span>
        </button>
    </div>

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content glass-card border-0">
                <form action="{{ route('superadmin.add.admin') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 p-4">
                        <div>
                            <h5 class="modal-title fw-bold gradient-text" id="addAdminModalLabel">Add New Admin</h5>
                            <p class="text-muted small mb-0">Manually add a new admin to the system</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control border-0 shadow-sm" placeholder="Admin Name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control border-0 shadow-sm" placeholder="admin@example.com" required>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" 
                            class="flex items-center space-x-2 px-5 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
                            <i class="bi bi-person-plus"></i>
                            <span>Add Admin</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Current Admins -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-soft-gray-800">Manage Admins</h3>
            <div class="flex items-center space-x-2 text-sm text-soft-gray-600">
                <i class="bi bi-people"></i>
                <span>Active Admin Accounts</span>
            </div>
        </div>

        @if($admins->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-soft-gray-700">
                    <thead>
                        <tr class="border-b border-purple-900/20 text-purple-300 uppercase text-xs tracking-wider">
                            <th class="text-left py-3 px-4">Name</th>
                            <th class="text-left py-3 px-4">Email</th>
                            <th class="text-left py-3 px-4">Status</th>
                            <th class="text-left py-3 px-4">Activity Count</th>
                            <th class="text-left py-3 px-4">Last Activity</th>
                            <th class="text-left py-3 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                            <tr class="border-b border-purple-900/10 hover:bg-purple-900/10 transition-all duration-300">
                                <td class="py-4 px-4 font-medium">{{ $admin->name }}</td>
                                <td class="py-4 px-4">{{ $admin->email }}</td>
                                <td class="py-4 px-4">
                                    @if($admin->is_online && $admin->last_activity && \Carbon\Carbon::parse($admin->last_activity)->gt(\Carbon\Carbon::now()->subHours(3)))
                                        <span class="inline-flex items-center px-3 py-1 bg-green-500/20 text-green-400 text-xs rounded-full">
                                            <i class="bi bi-circle-fill text-[8px] mr-1"></i> Online
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 bg-red-500/20 text-red-400 text-xs rounded-full">
                                            <i class="bi bi-circle-fill text-[8px] mr-1"></i> Offline
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">{{ $admin->activity_logs_count }}</td>
                                <td class="py-4 px-4">{{ $admin->last_activity ? $admin->last_activity->diffForHumans() : 'Never' }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <form action="{{ route('superadmin.demote.admin', $admin) }}" method="POST" onsubmit="return confirm('Demote this admin to user?')">
                                            @csrf
                                            <button class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl transition-all duration-300 text-sm">
                                                <i class="bi bi-arrow-down mr-1"></i>Demote
                                            </button>
                                        </form>
                                        <form action="{{ route('superadmin.delete.admin', $admin) }}" method="POST" onsubmit="return confirm('Are you sure? This will permanently delete the admin account!')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all duration-300 text-sm">
                                                <i class="bi bi-trash mr-1"></i>Delete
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
            <div class="text-center py-12">
                <i class="bi bi-person-x text-4xl text-purple-400 mb-4"></i>
                <p class="text-soft-gray-400">No admins found.</p>
            </div>
        @endif
    </div>
@endsection
