<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Company;


class EmployeeController extends Controller
{
    public function index()
{
    $employees = Employee::with('company')
        ->latest()
        ->paginate(10);

    return view('employees.index', compact('employees'));
}


    public function create()
{
    $companies = Company::all();
    return view('employees.create', compact('companies'));
}

public function edit(Employee $employee)
{
    $employee = Employee::with('company')
        ->latest()
        ->paginate(10);
    $companies = Company::all();
    return view('employees.edit', compact('employee', 'companies'));
}


    public function store(Request $request)
{
    $request->validate([
        'company_id'       => 'required|exists:companies,id',
        'name'             => 'required|string|max:255',
        'email'            => 'required|email|unique:employees,email',
        'department'       => 'required|string|max:100',
        'date_of_joining'  => 'required|date',
        'status'           => 'required|in:active,inactive',
    ]);

    Employee::create($request->only(
        'company_id',
        'name',
        'email',
        'department',
        'date_of_joining',
        'status'
    ));

    return redirect()
        ->route('employees.index')
        ->with('success', 'Employee added successfully.');
}


    

    public function update(Request $request, Employee $employee)
{
    $request->validate([
        'company_id'       => 'required|exists:companies,id',
        'name'             => 'required|string|max:255',
        'email'            => 'required|email|unique:employees,email,' . $employee->id,
        'department'       => 'required|string|max:100',
        'date_of_joining'  => 'required|date',
        'status'           => 'required|in:active,inactive',
    ]);

    $employee->update($request->only(
        'company_id',
        'name',
        'email',
        'department',
        'date_of_joining',
        'status'
    ));

    return redirect()
        ->route('employees.index')
        ->with('success', 'Employee updated successfully.');
}


    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
