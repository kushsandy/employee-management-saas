@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h2 class="fw-bold">HR Management Dashboard</h2>
        <p class="text-muted">Manage everything from one place</p>
    </div>

    <div class="row g-4">

        <!-- Company -->
        <div class="col-md-3">
            <a href="{{ route('companies.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm text-center">
                    <div class="card-body">
                        <div class="icon bg-primary text-white mb-3">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5 class="fw-semibold">Companies</h5>
                        <p class="text-muted small">Manage company details</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Employees -->
        <div class="col-md-3">
            <a href="{{ route('employees.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm text-center">
                    <div class="card-body">
                        <div class="icon bg-success text-white mb-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5 class="fw-semibold">Employees</h5>
                        <p class="text-muted small">Employee management</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Attendance -->
        <div class="col-md-3">
            <a href="{{ route('attendances.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm text-center">
                    <div class="card-body">
                        <div class="icon bg-warning text-white mb-3">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h5 class="fw-semibold">Attendance</h5>
                        <p class="text-muted small">Daily time tracking</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Leaves -->
        <div class="col-md-3">
            <a href="{{ route('leaves.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm text-center">
                    <div class="card-body">
                        <div class="icon bg-danger text-white mb-3">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h5 class="fw-semibold">Leave Management</h5>
                        <p class="text-muted small">Approve & track leaves</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

{{-- Custom Styles --}}
<style>
.dashboard-card {
    border-radius: 14px;
    transition: all 0.25s ease;
    border: none;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

.icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin: auto;
}
</style>
@endsection
