@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Add Employee</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('employees.store') }}">
                    @csrf

                    @include('employees.partials.form')

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
