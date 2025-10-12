@extends('layouts.superadmin')

@section('title', 'SuperAdmin Dashboard')

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-pastel-orange-600 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.dashboard') ? 'bg-pastel-orange-500 shadow-lg' : '' }}">
        <i class="bi bi-speedometer2 text-lg"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('superadmin.admins') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-pastel-orange-600 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.admins') ? 'bg-pastel-orange-500 shadow-lg' : '' }}">
        <i class="bi bi-people text-lg"></i>
        <span>Manage Admins</span>
    </a>
    <a href="{{ route('superadmin.activity.logs') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-pastel-orange-600 rounded-xl transition-all duration-300 {{ request()->routeIs('superadmin.activity.logs') ? 'bg-pastel-orange-500 shadow-lg' : '' }}">
        <i class="bi bi-clock-history text-lg"></i>
        <span>Activity Logs</span>
    </a>
@endsection

@section('header', 'SuperAdmin Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="glass-effect rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-soft-gray-600 text-sm font-medium">Total Admins</p>
                    <p class="text-3xl font-bold text-pastel-orange-600">{{ $adminCount }}</p>
                </div>
                <div class="w-12 h-12 bg-pastel-orange-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-people-fill text-pastel-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="glass-effect rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-soft-gray-600 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-pastel-orange-600">{{ $userCount }}</p>
                </div>
                <div class="w-12 h-12 bg-pastel-orange-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-person-check-fill text-pastel-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="glass-effect rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-soft-gray-600 text-sm font-medium">Pending Requests</p>
                    <p class="text-3xl font-bold text-pastel-orange-600">{{ $pendingRequests }}</p>
                </div>
                <div class="w-12 h-12 bg-pastel-orange-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-clock-fill text-pastel-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass-effect rounded-2xl p-6 mb-8">
        <h3 class="text-xl font-bold text-soft-gray-800 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-4">
            <button class="flex items-center space-x-2 px-6 py-3 bg-pastel-orange-500 hover:bg-pastel-orange-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg" data-bs-toggle="modal" data-bs-target="#promoteAdminModal">
                <i class="bi bi-person-plus"></i>
                <span>Promote to Admin</span>
            </button>
            <button class="flex items-center space-x-2 px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg" data-bs-toggle="modal" data-bs-target="#promoteUserModal">
                <i class="bi bi-person-plus"></i>
                <span>Promote to User</span>
            </button>
        </div>
    </div>

    <!-- Registered Users -->
    <div class="glass-effect rounded-2xl p-6">
        <h3 class="text-xl font-bold text-soft-gray-800 mb-6">Registered Users</h3>
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-soft-gray-200">
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Name</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Email</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Role</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Status</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Last Activity</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b border-soft-gray-100 hover:bg-pastel-orange-50 transition-colors duration-200">
                            <td class="py-4 px-4 text-soft-gray-800 font-medium">{{ $user->name }}</td>
                            <td class="py-4 px-4 text-soft-gray-600">{{ $user->email }}</td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    @if($user->role === 'superadmin') bg-red-100 text-red-800
                                    @elseif($user->role === 'admin') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if($user->is_online && $user->last_activity && \Carbon\Carbon::parse($user->last_activity)->gt(\Carbon\Carbon::now()->subHours(3)))
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 rounded-full mr-2 bg-green-500"></div>
                                        <span class="text-sm text-green-600">Online</span>
                                    </div>
                                @else
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 rounded-full mr-2 bg-red-500"></div>
                                        <span class="text-sm text-red-600">Offline</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-soft-gray-600 text-sm">{{ $user->last_activity ? $user->last_activity->diffForHumans() : 'Never' }}</td>
                            <td class="py-4 px-4 text-soft-gray-600 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="bi bi-person-x text-4xl text-soft-gray-400 mb-4"></i>
                <p class="text-soft-gray-500">No registered users found.</p>
            </div>
        @endif
    </div>

    <!-- Promote Admin Modal -->
    <div class="modal fade" id="promoteAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-2xl border-0 shadow-2xl">
                <form action="{{ route('superadmin.promote.admin') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 p-6">
                        <h5 class="modal-title text-xl font-bold text-soft-gray-800">Promote to Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-6">
                        <div class="mb-4">
                            <label class="form-label text-soft-gray-700 font-medium">User Email</label>
                            <input type="email" name="email" class="form-control rounded-xl border-soft-gray-200 focus:border-pastel-orange-400 focus:ring-pastel-orange-400" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-6">
                        <button type="button" class="px-6 py-2 text-soft-gray-600 hover:text-soft-gray-800 transition-colors duration-200" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-pastel-orange-500 hover:bg-pastel-orange-600 text-white rounded-xl transition-all duration-300">Promote</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Promote User Modal -->
    <div class="modal fade" id="promoteUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-2xl border-0 shadow-2xl">
                <form action="{{ route('superadmin.promote.user') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 p-6">
                        <h5 class="modal-title text-xl font-bold text-soft-gray-800">Promote to User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-6">
                        <div class="mb-4">
                            <label class="form-label text-soft-gray-700 font-medium">User Email</label>
                            <input type="email" name="email" class="form-control rounded-xl border-soft-gray-200 focus:border-pastel-orange-400 focus:ring-pastel-orange-400" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-6">
                        <button type="button" class="px-6 py-2 text-soft-gray-600 hover:text-soft-gray-800 transition-colors duration-200" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-all duration-300">Promote</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection