@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Edit Employee</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')

                    @include('employees.partials.form')

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
