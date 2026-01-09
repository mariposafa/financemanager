@extends('layouts.app')

@section('title', 'News & Information')

@section('sidebar')
    <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}" class="{{ request()->routeIs('user.transactions') ? 'active' : '' }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}" class="{{ request()->routeIs('user.reports') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.news') }}" class="{{ request()->routeIs('user.news') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', 'News & Information')
@section('subheader', 'Stay updated with the latest news from the Finance Manager team.')

@section('content')
<div class="row">
    @forelse($news as $item)
        <div class="col-md-4 mb-4">
            <div class="glass-card p-3 rounded-3 h-100 shadow-sm">

                {{-- 🖼️ News Image --}}
                @if($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}" 
                         alt="news image"
                         class="img-fluid rounded mb-3"
                         style="object-fit:cover;height:180px;width:100%;">
                @endif

                {{-- 📰 Title and Summary --}}
                <h5 class="fw-bold gradient-text">{{ $item->title }}</h5>
                <p class="text-muted small mb-1">
                    <i class="bi bi-calendar-event"></i> 
                    {{ $item->created_at->translatedFormat('d M Y') }}
                </p>
                <p>{{ Str::limit(strip_tags($item->content), 120) }}</p>

                {{-- 🔗 Read More Button (redirects to full news page) --}}
                <a href="{{ route('user.news.show', $item->id) }}" 
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-book"></i> Read More
                </a>

            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted">
            <i class="bi bi-newspaper fs-1 d-block mb-2"></i>
            <p>No news is available at the moment.</p>
        </div>
    @endforelse
</div>

{{-- 🔄 Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $news->links('pagination::bootstrap-5') }}
</div>

{{-- ✨ Style --}}
<style>
.glass-card {
    background: rgba(255,255,255,0.45);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}
.glass-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}
.gradient-text {
    background: linear-gradient(90deg, #007bff, #00bcd4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
</style>
@endsection
