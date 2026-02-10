@extends('layouts.app')

@section('title', 'Leave Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Leave Requests</h4>
    <a href="{{ route('leaves.create') }}" class="btn btn-primary">+ Apply Leave</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <table class="table mb-0">
        <thead class="table-light">
            <tr>
                <th>Employee</th>
                <th>Type</th>
                <th>Date Range</th>
                <th>Days</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($leaves as $leave)
            <tr>
                <td>{{ $leave->employee->name }}</td>
                <td>{{ ucfirst($leave->leave_type) }}</td>
                <td>{{ $leave->start_date }} → {{ $leave->end_date }}</td>
                <td>{{ $leave->total_days }}</td>
                <td>
                    <span class="badge bg-{{ 
                        $leave->status === 'approved' ? 'success' : 
                        ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst($leave->status) }}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#updateLeaveModal"
        data-id="{{ $leave->id }}"
        data-status="{{ $leave->status }}">
    Update
</button>


                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $leaves->links() }}</div>
<!-- Update Leave Modal -->
<div class="modal fade" id="updateLeaveModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="updateLeaveForm">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Leave Status</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="leaveStatus"
                                class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-success">
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('updateLeaveModal');
    const form = document.getElementById('updateLeaveForm');
    const statusSelect = document.getElementById('leaveStatus');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const leaveId = button.getAttribute('data-id');
        const currentStatus = button.getAttribute('data-status');

        form.action = `/leaves/${leaveId}`;
        statusSelect.value = currentStatus;
    });
});
</script>

@endsection
