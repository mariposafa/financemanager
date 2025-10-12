@extends('layouts.superadmin')

@section('title', 'Manage Admins')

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

@section('header', 'Manage Admins')

@section('content')
    <!-- Pending Admin Requests -->
    <div class="glass-effect rounded-2xl p-6 mb-8">
        <h3 class="text-xl font-bold text-soft-gray-800 mb-6">Pending Admin Requests</h3>
        @if($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-soft-gray-200">
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Email</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Requested By</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Date</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                        <tr class="border-b border-soft-gray-100 hover:bg-pastel-orange-50 transition-colors duration-200">
                            <td class="py-4 px-4 text-soft-gray-800 font-medium">{{ $req->email }}</td>
                            <td class="py-4 px-4 text-soft-gray-600">{{ $req->requester->email ?? 'N/A' }}</td>
                            <td class="py-4 px-4 text-soft-gray-600">{{ $req->created_at->format('M d, Y H:i') }}</td>
                            <td class="py-4 px-4">
                                <div class="flex space-x-2">
                                    <form action="{{ route('superadmin.approve.request', $req) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg text-sm">
                                            <i class="bi bi-check-lg mr-1"></i>Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.deny.request', $req) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg text-sm">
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
                <p class="text-soft-gray-500">No pending requests</p>
            </div>
        @endif
    </div>

    <!-- Current Admins -->
    <div class="glass-effect rounded-2xl p-6">
        <h3 class="text-xl font-bold text-soft-gray-800 mb-6">Current Admins</h3>
        @if($admins->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-soft-gray-200">
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Name</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Email</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Status</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Activity Count</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Last Activity</th>
                            <th class="text-left py-3 px-4 text-soft-gray-600 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr class="border-b border-soft-gray-100 hover:bg-pastel-orange-50 transition-colors duration-200">
                            <td class="py-4 px-4 text-soft-gray-800 font-medium">{{ $admin->name }}</td>
                            <td class="py-4 px-4 text-soft-gray-600">{{ $admin->email }}</td>
                            <td class="py-4 px-4">
                                @if($admin->is_online && $admin->last_activity && \Carbon\Carbon::parse($admin->last_activity)->gt(\Carbon\Carbon::now()->subHours(3)))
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
                            <td class="py-4 px-4 text-soft-gray-600">{{ $admin->activity_logs_count }}</td>
                            <td class="py-4 px-4 text-soft-gray-600">{{ $admin->last_activity ? $admin->last_activity->diffForHumans() : 'Never' }}</td>
                            <td class="py-4 px-4">
                                <div class="flex space-x-2">
                                    <form action="{{ route('superadmin.demote.admin', $admin) }}" method="POST" class="inline" onsubmit="return confirm('Demote this admin to user?')">
                                        @csrf
                                        <button class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg text-sm">
                                            <i class="bi bi-arrow-down mr-1"></i>Demote
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.delete.admin', $admin) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will permanently delete the admin account and all associated data!')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all duration-300 hover:shadow-lg text-sm">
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
                <i class="bi bi-person-x text-4xl text-soft-gray-400 mb-4"></i>
                <p class="text-soft-gray-500">No admins found.</p>
            </div>
        @endif
    </div>
@endsection