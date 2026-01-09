@extends('layouts.app')

@section('title', $news->title)
@section('header', $news->title)
@section('subheader', $news->created_at->translatedFormat('d F Y'))

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('admin.users') }}"><i class="bi bi-people"></i> Manage Users</a>
    <a href="{{ route('admin.transactions') }}"><i class="bi bi-receipt"></i> Manage All Transactions</a>
    <a href="{{ route('admin.categories') }}"><i class="bi bi-tags"></i> Manage Categories</a> 
    <a href="{{ route('admin.activity.logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
    <a href="{{ route('admin.financial.report') }}"><i class="bi bi-trophy"></i> Manage Financial Report</a> 
    <a href="{{ route('admin.news.index') }}" class="active"><i class="bi bi-newspaper"></i> Manage News</a>
@endsection

@section('content')
<div class="glass-card p-4 rounded-3 shadow-sm">
    {{-- 📰 Judul dan tanggal --}}
    <h2 class="fw-bold gradient-text mb-3">{{ $news->title }}</h2>
    <p class="text-muted mb-4">
        <i class="bi bi-calendar-event"></i>
        {{ $news->created_at->translatedFormat('d F Y') }}
    </p>

    {{-- 🖼️ Gambar berita --}}
    @if($news->image)
        <img src="{{ asset('storage/'.$news->image) }}" 
             class="img-fluid rounded mb-4 shadow-sm"
             alt="{{ $news->title }}"
             style="object-fit:cover; width:100%; max-height:420px;">
    @endif

    {{-- 🧾 Isi berita --}}
    <div class="text-secondary fs-6" style="line-height:1.8;">
        {!! nl2br(e($news->content)) !!}
    </div>

    {{-- 🔙 Tombol kembali --}}
    <div class="mt-4 text-end">
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to News List
        </a>
    </div>
</div>

{{-- 🌫️ Efek glass tambahan --}}
<style>
.glass-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
</style>
@endsection
