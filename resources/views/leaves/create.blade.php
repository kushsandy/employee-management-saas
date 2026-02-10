@extends('layouts.app')

@section('title', 'Apply Leave')

@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
<div class="card-body">
<h5 class="mb-3">Apply for Leave</h5>

<form method="POST" action="{{ route('leaves.store') }}">
@csrf

<div class="mb-3">
<label>Employee</label>
<select name="employee_id" class="form-select" required>
@foreach($employees as $employee)
<option value="{{ $employee->id }}">{{ $employee->name }}</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>Leave Type</label>
<select name="leave_type" class="form-select">
<option value="sick">Sick</option>
<option value="casual">Casual</option>
<option value="paid">Paid</option>
</select>
</div>

<div class="row">
<div class="col">
<label>Start Date</label>
<input type="date" name="start_date" class="form-control" required>
</div>
<div class="col">
<label>End Date</label>
<input type="date" name="end_date" class="form-control" required>
</div>
</div>

<div class="mt-3">
<label>Reason</label>
<textarea name="reason" class="form-control"></textarea>
</div>

<div class="mt-4 text-end">
<button class="btn btn-success">Submit</button>
</div>
</form>
</div>
</div>
@endsection
