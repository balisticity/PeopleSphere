<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    // Employee presses "Time In"
    public function timeIn(Request $request)
    {
        $employee = $request->user()->employee;
        abort_if(!$employee, 403, 'No employee profile found for your account.');

        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employee->id, 'date' => today()->toDateString()],
            ['time_in' => now()]
        );

        if (!$attendance->wasRecentlyCreated) {
            return back()->with('error', 'You already timed in today.');
        }

        return back()->with('success', 'Timed in at ' . now()->format('h:i A') . '.');
    }

    // Employee presses "Time Out"
    public function timeOut(Request $request)
    {
        $employee = $request->user()->employee;
        abort_if(!$employee, 403, 'No employee profile found for your account.');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today()->toDateString())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'You have not timed in today.');
        }

        if ($attendance->time_out) {
            return back()->with('error', 'You already timed out today.');
        }

        $attendance->update(['time_out' => now()]);

        return back()->with('success', 'Timed out at ' . now()->format('h:i A') . '.');
    }

    // Admin/HR monitoring page
    public function index(Request $request)
    {
        $day = $request->filled('date') ? Carbon::parse($request->date) : today();
        $date = $day->toDateString();
        $isToday = $day->isToday();

        $employees = Employee::with([
                'user',
                'department',
                'attendances' => fn ($q) => $q->where('date', $date),
            ])
            ->where('status', '!=', 'terminated')
            ->when($request->department, fn ($q, $d) => $q->where('department_id', $d))
            ->get()
            ->sortBy(fn ($e) => $e->user->name)
            ->values();

        $onlineCount = User::where('last_seen_at', '>=', now()->subMinutes(5))->count();
        $timedIn = $employees->filter(fn ($e) => $e->attendances->isNotEmpty())->count();
        $notIn = $employees->count() - $timedIn;
        $departments = Department::orderBy('name')->get();

        return view('attendance.index', compact(
            'employees', 'departments', 'day', 'isToday', 'onlineCount', 'timedIn', 'notIn'
        ));
    }

    // Admin/HR: correct a record (e.g. forgot to time out)
    public function edit(Attendance $attendance)
    {
        $attendance->load('employee.user');

        return view('attendance.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'time_in' => 'required|date',
            'time_out' => 'nullable|date|after:time_in',
        ]);

        $attendance->update($data);

        return redirect()->route('attendance.index', ['date' => $attendance->date->toDateString()])
            ->with('success', 'Attendance record updated.');
    }

    // Admin only
    public function destroy(Attendance $attendance)
    {
        $date = $attendance->date->toDateString();
        $attendance->delete();

        return redirect()->route('attendance.index', ['date' => $date])
            ->with('success', 'Attendance record deleted.');
    }
}