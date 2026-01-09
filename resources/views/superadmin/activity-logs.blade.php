@extends('layouts.superadmin')

@section('title', 'Activity Logs')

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

    <!-- Logout button di bawah -->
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

@section('header', 'Activity Logs')

@section('content')
    <!-- Kartu utama -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-soft-gray-800">Admin Activity Logs</h3>
            <div class="flex items-center space-x-2 text-sm text-soft-gray-600">
                <i class="bi bi-info-circle"></i>
                <span>Showing recent admin activities</span>
            </div>
        </div>
        
        @if($logs->count() > 0)
            <div class="space-y-4">
                @foreach($logs as $log)
                <div class="glass-effect rounded-xl p-5 border border-purple-900/20 hover:border-purple-400 hover:shadow-purple-500/30 transition-all duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-purple-200/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-person-check text-purple-400"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <h4 class="font-semibold text-purple-200">{{ $log->action }}</h4>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-300/20 text-purple-300">
                                        Admin
                                    </span>
                                </div>
                                <p class="text-soft-gray-400 text-sm mb-2">{{ $log->description }}</p>
                                <div class="flex items-center space-x-4 text-xs text-soft-gray-500">
                                    <div class="flex items-center space-x-1">
                                        <i class="bi bi-person text-purple-300"></i>
                                        <span>{{ $log->user->name ?? 'Unknown User' }}</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="bi bi-clock text-purple-300"></i>
                                        <span>{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="bi bi-calendar text-purple-300"></i>
                                        <span>{{ $log->created_at->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $logs->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="bi bi-clock-history text-4xl text-purple-400 mb-4"></i>
                <p class="text-soft-gray-400">No activity logs found.</p>
            </div>
        @endif
    </div>
@endsection
