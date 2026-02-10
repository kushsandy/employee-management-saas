@extends('layouts.app')

@section('title', 'Update Leave Status')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-body">
        <h5 class="mb-4">Update Leave Request</h5>

        <div class="mb-3">
           <strong>Employee:</strong>
{{ optional($leave->employee)->name ?? 'Employee removed' }}

        </div>

        <div class="mb-3">
            <strong>Leave Type:</strong> {{ ucfirst($leave->leave_type) }}
        </div>

        <div class="mb-3">
            <strong>Date Range:</strong>
            {{ $leave->start_date }} → {{ $leave->end_date }}
            ({{ $leave->total_days }} days)
        </div>

        <div class="mb-3">
            <strong>Reason:</strong><br>
            {{ $leave->reason ?? '—' }}
        </div>

        <hr>

       <form method="POST" action="{{ route('leaves.update', $leave->id) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="pending"  @selected($leave->status === 'pending')>
                        Pending
                    </option>
                    <option value="approved" @selected($leave->status === 'approved')>
                        Approved
                    </option>
                    <option value="rejected" @selected($leave->status === 'rejected')>
                        Rejected
                    </option>
                </select>
            </div>

            <div class="text-end">
                <a href="{{ route('leaves.index') }}" class="btn btn-secondary">
                    Back
                </a>
                <button class="btn btn-success">
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
