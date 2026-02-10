<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->latest('attendance_date')
            ->paginate(10);

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::with('company')->get();
        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'clock_in'    => 'required|date_format:H:i',
        ]);

        $today = Carbon::today();

        // ✅ One clock-in per day
        $exists = Attendance::where('employee_id', $request->employee_id)
            ->where('attendance_date', $today)
            ->exists();

        if ($exists) {
            return back()->withErrors('Employee already clocked in today.');
        }

        $employee = Employee::findOrFail($request->employee_id);

        Attendance::create([
            'company_id'       => $employee->company_id,
            'employee_id'      => $employee->id,
            'attendance_date'  => $today,
            'clock_in'         => $request->clock_in,
        ]);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Clock-in recorded.');
    }

    public function edit(Attendance $attendance)
    {
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'clock_out' => 'required|date_format:H:i',
        ]);

        // ✅ Clock-out only after clock-in
        if (!$attendance->clock_in) {
            return back()->withErrors('Clock-in required before clock-out.');
        }

        $clockIn  = Carbon::parse($attendance->clock_in);
        $clockOut = Carbon::parse($request->clock_out);

        if ($clockOut->lessThanOrEqualTo($clockIn)) {
            return back()->withErrors('Clock-out must be after clock-in.');
        }

        // ✅ Calculate total hours
        $totalHours = $clockIn->diffInMinutes($clockOut) / 60;

        $attendance->update([
            'clock_out'    => $request->clock_out,
            'total_hours'  => round($totalHours, 2),
        ]);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Clock-out recorded.');
    }
}
