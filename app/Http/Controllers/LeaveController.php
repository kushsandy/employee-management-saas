<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Leave;
use App\Models\Employee;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('employee')->latest()->paginate(10);
        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('leaves.create', compact('employees'));
    }

    public function store(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'leave_type' => 'required|string',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'nullable|string',
    ]);

    // ✅ Fetch employee first
    $employee = Employee::findOrFail($request->employee_id);

    Leave::create([
        'company_id'   => $employee->company_id, // ✅ CORRECT SOURCE
        'employee_id'  => $employee->id,
        'leave_type'   => $request->leave_type,
        'start_date'   => $request->start_date,
        'end_date'     => $request->end_date,
        'reason'       => $request->reason,
    ]);

    return redirect()->route('leaves.index')
        ->with('success', 'Leave request submitted');
}


    public function edit(Leave $leave)
    {
        $employees = Employee::all();
        return view('leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, Leave $leave)
{
    

    $request->validate([
        'status' => 'required|in:pending,approved,rejected',
    ]);

    $leave->update(['status' => $request->status]);

    return back()->with('success', 'Leave status updated');
}


    public function destroy(Leave $leave)
    {
        $leave->delete();
        return back()->with('success', 'Leave deleted');
    }
}
