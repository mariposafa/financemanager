@extends('layouts.app')

@section('title', 'Savings Goals')

@section('sidebar')
   <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('user.transactions') }}" class="{{ request()->routeIs('user.transactions') ? 'active' : '' }}"><i class="bi bi-receipt"></i> My Transactions</a>
    <a href="{{ route('user.reports') }}" class="{{ request()->routeIs('user.reports') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Reports</a>
    <a href="{{ route('user.budgeting') }}"><i class="bi bi-piggy-bank"></i> Budgeting & Planning</a>
    <a href="{{ route('user.savings') }}" class="{{ request()->routeIs('user.savings') ? 'active' : '' }}"><i class="bi bi-coin"></i> Savings Goal </a>
    <a href="{{ route('user.news') }}" class="{{ request()->routeIs('user.news') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> News & Information</a>
@endsection

@section('header', 'Savings Goals')
@section('subheader', "Set goals, stay motivated, and watch your savings grow.")

@section('content')
<div class="glass-card rounded-3 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold gradient-text mb-0"><i class="bi bi-bullseye me-2"></i> My Savings Goals</h5>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addGoalModal">
            <i class="bi bi-plus-circle me-1"></i> Add Goal
        </button>
    </div>

    @forelse($goals as $goal)
        @php
            $progress = $goal->target_amount > 0 ? min(($goal->current_amount / $goal->target_amount) * 100, 100) : 0;
            $isCompleted = $goal->current_amount >= $goal->target_amount;
        @endphp

        <div class="p-4 mb-3 rounded-3 shadow-sm"
             style="background: {{ $isCompleted ? 'linear-gradient(135deg, #10b981, #059669)' : 'linear-gradient(135deg, #f0f9ff, #e0f2fe)' }};
                    color: {{ $isCompleted ? 'white' : '#1e3a8a' }};">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-1">{{ $goal->title }}</h6>
                <div>
                    <button class="btn btn-sm btn-warning me-1"
                            onclick="editGoal({{ $goal->id }}, '{{ $goal->title }}', {{ $goal->target_amount }}, {{ $goal->current_amount }}, '{{ $goal->deadline }}')">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="{{ route('user.savings.delete', $goal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this goal?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            <p class="small mb-2">Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }} | Saved: Rp {{ number_format($goal->current_amount, 0, ',', '.') }}</p>
            <div class="progress rounded-pill mb-2" style="height: 10px;">
                <div class="progress-bar {{ $isCompleted ? 'bg-success' : 'bg-primary' }}" style="width: {{ $progress }}%"></div>
            </div>
            <div class="d-flex justify-content-between small">
                <span>{{ number_format($progress, 0) }}%</span>
                @if($goal->deadline)
                    <span><i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($goal->deadline)->format('d M Y') }}</span>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted text-center mt-3">No savings goals yet. Start one below!</p>
    @endforelse
</div>

<!-- ✅ Add Goal Modal -->
<div class="modal fade" id="addGoalModal" tabindex="-1" aria-labelledby="addGoalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('user.savings.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Add New Goal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Goal Title</label>
          <input type="text" name="title" class="form-control mb-3" required>
          <label class="form-label">Target Amount (Rp)</label>
          <input type="number" name="target_amount" class="form-control mb-3" required>
          <label class="form-label">Current Saved (Rp)</label>
          <input type="number" name="current_amount" class="form-control mb-3" value="0" required>
          <label class="form-label">Deadline</label>
          <input type="date" name="deadline" class="form-control">
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Add Goal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Edit Goal Modal (single reusable) -->
<div class="modal fade" id="editGoalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editGoalForm" method="POST">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Goal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Title</label>
          <input type="text" id="edit_title" name="title" class="form-control mb-3" required>
          <label class="form-label">Target Amount (Rp)</label>
          <input type="number" id="edit_target" name="target_amount" class="form-control mb-3" required>
          <label class="form-label">Current Saved (Rp)</label>
          <input type="number" id="edit_current" name="current_amount" class="form-control mb-3" required>
          <label class="form-label">Deadline</label>
          <input type="date" id="edit_deadline" name="deadline" class="form-control">
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
function editGoal(id, title, target, current, deadline) {
    const modal = new bootstrap.Modal(document.getElementById('editGoalModal'));
    const form = document.getElementById('editGoalForm');
    form.action = `/user/savings/${id}`;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_target').value = target;
    document.getElementById('edit_current').value = current;
    document.getElementById('edit_deadline').value = deadline ?? '';
    modal.show();
}
</script>
@endsection

@push('styles')
<style>
.modal { z-index: 3000 !important; }
.modal-backdrop { z-index: 2999 !important; background-color: rgba(0,0,0,0.6) !important; }
</style>
@endpush
