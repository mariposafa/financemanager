@extends('layouts.superadmin')

@section('title', 'SuperAdmin Dashboard')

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

@section('header', 'SuperAdmin Dashboard')

@section('content')
    <div class="space-y-10">

        <!-- === Top Summary Cards === -->
        <div class="grid md:grid-cols-3 gap-6">
            <div class="glass-effect rounded-2xl p-6 flex items-center justify-between">
                <div>
                    <p class="text-purple-300 text-sm mb-1">Total Admins</p>
                    <h3 class="text-3xl font-bold text-white">{{ $adminCount }}</h3>
                </div>
                <div class="bg-purple-900/40 p-3 rounded-xl">
                    <i class="bi bi-people-fill text-purple-400 text-2xl"></i>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 flex items-center justify-between">
                <div>
                    <p class="text-purple-300 text-sm mb-1">Total Users</p>
                    <h3 class="text-3xl font-bold text-white">{{ $userCount }}</h3>
                </div>
                <div class="bg-purple-900/40 p-3 rounded-xl">
                    <i class="bi bi-person-check-fill text-purple-400 text-2xl"></i>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 flex items-center justify-between">
                <div>
                    <p class="text-purple-300 text-sm mb-1">Pending Requests</p>
                    <h3 class="text-3xl font-bold text-white">{{ $pendingRequests }}</h3>
                </div>
                <div class="bg-purple-900/40 p-3 rounded-xl">
                    <i class="bi bi-clock-fill text-purple-400 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <h3 class="text-xl font-bold text-soft-gray-800 mb-4">Quick Actions</h3>
            <div class="flex flex-wrap gap-4">
                <!-- Promote to Admin -->
                <button class="flex items-center space-x-2 px-6 py-3 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg" 
                data-bs-toggle="modal" data-bs-target="#promoteAdminModal">
                <i class="bi bi-person-plus"></i>
                <span>Promote to Admin</span>
                </button>

                <!-- Promote to User -->
                <button class="flex items-center space-x-2 px-6 py-3 bg-indigo-500 hover:bg-indigo-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg"
                data-bs-toggle="modal" data-bs-target="#promoteUserModal">
                <i class="bi bi-person-plus"></i>
                <span>Promote to User</span>
                </button>

            </div>
        </div>


        <!-- === Activity Overview Table === -->
        <div class="glass-effect rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-purple-200">Recent User Activity</h3>
                <div class="flex items-center space-x-2 text-sm text-purple-300">
                    <i class="bi bi-activity"></i>
                    <span>Last 10 logins</span>
                </div>
            </div>

            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-purple-100">
                        <thead>
                            <tr class="border-b border-purple-900/30 text-purple-300 uppercase tracking-wider text-xs">
                                <th class="text-left py-3 px-4">Name</th>
                                <th class="text-left py-3 px-4">Email</th>
                                <th class="text-left py-3 px-4">Role</th>
                                <th class="text-left py-3 px-4">Status</th>
                                <th class="text-left py-3 px-4">Last Activity</th>
                                <th class="text-left py-3 px-4">Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-purple-900/10 hover:bg-purple-900/10 transition-all duration-300">
                                    <td class="py-4 px-4 font-medium text-white">{{ $user->name }}</td>
                                    <td class="py-4 px-4">{{ $user->email }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 rounded-full text-xs 
                                            @if($user->role === 'superadmin') bg-red-500/20 text-red-400 
                                            @elseif($user->role === 'admin') bg-yellow-500/20 text-yellow-400 
                                            @else bg-green-500/20 text-green-400 @endif">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($user->is_online && $user->last_activity && \Carbon\Carbon::parse($user->last_activity)->gt(\Carbon\Carbon::now()->subHours(3)))
                                            <span class="inline-flex items-center px-3 py-1 bg-green-500/20 text-green-400 text-xs rounded-full">
                                                <i class="bi bi-circle-fill text-[8px] mr-1"></i> Online
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 bg-red-500/20 text-red-400 text-xs rounded-full">
                                                <i class="bi bi-circle-fill text-[8px] mr-1"></i> Offline
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">{{ $user->last_activity ? $user->last_activity->diffForHumans() : 'Never' }}</td>
                                    <td class="py-4 px-4">{{ $user->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-purple-300">
                    <i class="bi bi-person-x text-4xl mb-4"></i>
                    <p>No recent user activity found.</p>
                </div>
            @endif
        </div>
        <!-- Promote Admin Modal -->
        <div class="modal fade" id="promoteAdminModal" tabindex="-1" aria-labelledby="promoteAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content glass-card border-0">
                    <form action="{{ route('superadmin.promote.admin') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0 p-4">
                            <div>
                                <h5 class="modal-title fw-bold gradient-text" id="promoteAdminModalLabel">Promote to Admin</h5>
                                <p class="text-muted small mb-0">Upgrade a user’s role to admin privileges</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">User Email</label>
                                <input type="email" name="email"
                                    class="form-control border-0 shadow-sm"
                                    placeholder="user@example.com" required>
                            </div>
                        </div>

                        <div class="modal-footer border-0 p-4">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" 
                                class="flex items-center space-x-2 px-5 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
                                <i class="bi bi-arrow-up-circle"></i>
                                <span>Promote</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Promote User Modal -->
        <div class="modal fade" id="promoteUserModal" tabindex="-1" aria-labelledby="promoteUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content glass-card border-0">
                    <form action="{{ route('superadmin.promote.user') }}" method="POST">
                        @csrf
                        <div class="modal-header border-0 p-4">
                            <div>
                                <h5 class="modal-title fw-bold gradient-text" id="promoteUserModalLabel">Promote to User</h5>
                                <p class="text-muted small mb-0">Demote an admin back to standard user role</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">User Email</label>
                                <input type="email" name="email"
                                    class="form-control border-0 shadow-sm"
                                    placeholder="admin@example.com" required>
                            </div>
                        </div>

                        <div class="modal-footer border-0 p-4">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" 
                                class="flex items-center space-x-2 px-5 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
                                <i class="bi bi-person-check"></i>
                                <span>Promote</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
