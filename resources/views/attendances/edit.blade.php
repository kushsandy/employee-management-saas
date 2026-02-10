@extends('layouts.app')

@section('title', 'Clock Out')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Clock Out</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('attendances.update', $attendance) }}">
                    @csrf
                    @method('PUT')

                    <p><strong>Employee:</strong> {{ $attendance->employee->name }}</p>
                    <p><strong>Clock In:</strong> {{ $attendance->clock_in }}</p>

                    <div class="mb-3">
                        <label class="form-label">Clock Out Time</label>
                        <input type="time" name="clock_out" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Back</a>
                        <button class="btn btn-primary">Clock Out</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
