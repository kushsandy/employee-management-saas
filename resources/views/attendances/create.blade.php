@extends('layouts.app')

@section('title', 'Clock In')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Clock In</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('attendances.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select">
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }} ({{ $employee->company->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Clock In Time</label>
                        <input type="time" name="clock_in" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Back</a>
                        <button class="btn btn-primary">Clock In</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
