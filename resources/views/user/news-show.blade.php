@extends('layouts.app')

@section('title', $news->title)

@section('sidebar')
    <a href="{{ route('user.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}"><i class="bi bi-coin"></i> Savings Goals</a>
    <a href="{{ route('user.news') }}" class="active"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', $news->title)
@section('subheader', $news->created_at->translatedFormat('d F Y'))

@section('content')
<div class="glass-card p-4 rounded-3 shadow-sm">
    @if($news->image)
        <img src="{{ asset('storage/'.$news->image) }}" 
             class="img-fluid rounded mb-4"
             style="object-fit:cover; width:100%; max-height:400px;">
    @endif

    <div class="text-secondary" style="line-height:1.8;">
        {!! nl2br(e($news->content)) !!}
    </div>

    <div class="mt-4 text-end">
        <a href="{{ route('user.news') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to the List News
        </a>
    </div>
</div>

<style>
.glass-card {
    background: rgba(255,255,255,0.5);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.2);
}
</style>
@endsection
