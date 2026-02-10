@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Attendance</h4>
    <a href="{{ route('attendances.create') }}" class="btn btn-primary">
        + Clock In
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Employee</th>
                    <th>Company</th>
                    <th>Date</th>
                    <th>Clock In</th>
                    <th>Clock Out</th>
                    <th>Total Hours</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->employee->name }}</td>
                        <td>{{ $attendance->company->name }}</td>
                        <td>{{ $attendance->attendance_date }}</td>
                        <td>{{ $attendance->clock_in ?? '-' }}</td>
                        <td>{{ $attendance->clock_out ?? '-' }}</td>
                        <td>{{ $attendance->total_hours ?? '-' }}</td>
                        <td>
                            @if(!$attendance->clock_out)
                                <a href="{{ route('attendances.edit', $attendance) }}"
                                   class="btn btn-sm btn-warning">
                                    Clock Out
                                </a>
                            @else
                                <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            No attendance records.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $attendances->links() }}
</div>
@endsection
