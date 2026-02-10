@extends('layouts.app')

@section('title', 'Edit Company')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Edit Company</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('companies.update', $company) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $company->name) }}">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Company Email</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $company->email) }}">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('companies.index') }}"
                           class="btn btn-secondary">
                            Back
                        </a>

                        <button class="btn btn-primary">
                            Update Company
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
