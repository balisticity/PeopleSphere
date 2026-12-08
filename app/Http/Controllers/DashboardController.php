<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('employee.department');
        $data = ['user' => $user];

        $data['todayAttendance'] = $user->employee
            ? $user->employee->attendances()->where('date', today()->toDateString())->first()
            : null;

        if ($user->role !== 'employee') {
            $data['totalEmployees'] = Employee::count();
            $data['activeEmployees'] = Employee::where('status', 'active')->count();
            $data['presentToday'] = Attendance::where('date', today()->toDateString())->count();
            $data['onLeaveToday'] = LeaveRequest::where('status', 'approved')
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->count();
            $data['pendingLeaves'] = LeaveRequest::where('status', 'pending')->count();
            $data['monthPayroll'] = Payroll::whereYear('period_start', now()->year)
                ->whereMonth('period_start', now()->month)
                ->sum('net_pay');
            $data['departments'] = Department::withCount('employees')->orderBy('name')->get();
            $data['recentLeaves'] = LeaveRequest::with('employee.user')->latest()->take(5)->get();
        } else {
            $data['myLeaves'] = $user->employee
                ? $user->employee->leaveRequests()->latest()->take(5)->get()
                : collect();
            $data['latestPayslip'] = $user->employee
                ? $user->employee->payrolls()->where('status', 'paid')->latest('period_start')->first()
                : null;
        }

        return view('dashboard', $data);
    }
}