<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('name')->get();

        return view('reports.index', compact('departments'));
    }

    public function employees(Request $request)
    {
        $rows = DB::table('employees')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->when($request->department, fn ($q, $d) => $q->where('employees.department_id', $d))
            ->when($request->status, fn ($q, $s) => $q->where('employees.status', $s))
            ->orderBy('users.name')
            ->select(
                'employees.employee_no', 'users.name', 'users.email', 'departments.name as department',
                'employees.position', 'users.role', 'employees.hire_date', 'employees.status'
            )
            ->get()
            ->map(fn ($r) => array_values((array) $r));

        return $this->output(
            $request, 'Employee Masterlist',
            ['Employee No.', 'Name', 'Email', 'Department', 'Position', 'Role', 'Hire date', 'Status'],
            $rows, 'employee-masterlist'
        );
    }

    public function attendance(Request $request)
    {
        $from = $request->input('from') ?: now()->startOfMonth()->toDateString();
        $to = $request->input('to') ?: now()->toDateString();

        $rows = DB::table('attendances')
            ->join('employees', 'employees.id', '=', 'attendances.employee_id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->whereBetween('attendances.date', [$from, $to])
            ->when($request->department, fn ($q, $d) => $q->where('employees.department_id', $d))
            ->orderBy('attendances.date')
            ->orderBy('users.name')
            ->select(
                'attendances.date', 'employees.employee_no', 'users.name',
                'departments.name as department', 'attendances.time_in', 'attendances.time_out'
            )
            ->get()
            ->map(function ($r) {
                $in = $r->time_in ? Carbon::parse($r->time_in) : null;
                $out = $r->time_out ? Carbon::parse($r->time_out) : null;

                return [
                    $r->date, $r->employee_no, $r->name, $r->department,
                    $in?->format('h:i A') ?? '',
                    $out?->format('h:i A') ?? '',
                    ($in && $out) ? round(abs($in->diffInMinutes($out)) / 60, 2) : '',
                ];
            });

        return $this->output(
            $request, "Attendance Report ($from to $to)",
            ['Date', 'Employee No.', 'Name', 'Department', 'Time in', 'Time out', 'Hours'],
            $rows, 'attendance-report'
        );
    }

    public function leaves(Request $request)
    {
        $from = $request->input('from') ?: now()->startOfYear()->toDateString();
        $to = $request->input('to') ?: now()->endOfYear()->toDateString();

        $rows = DB::table('leave_requests')
            ->join('employees', 'employees.id', '=', 'leave_requests.employee_id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->whereBetween('leave_requests.start_date', [$from, $to])
            ->when($request->status, fn ($q, $s) => $q->where('leave_requests.status', $s))
            ->orderBy('leave_requests.start_date')
            ->select(
                'users.name', 'departments.name as department', 'leave_requests.type',
                'leave_requests.start_date', 'leave_requests.end_date', 'leave_requests.status'
            )
            ->get()
            ->map(function ($r) {
                $days = (int) (abs(Carbon::parse($r->start_date)->diffInDays(Carbon::parse($r->end_date))) + 1);

                return [$r->name, $r->department, ucfirst($r->type), $r->start_date, $r->end_date, $days, ucfirst($r->status)];
            });

        return $this->output(
            $request, "Leave Report ($from to $to)",
            ['Employee', 'Department', 'Type', 'Start', 'End', 'Days', 'Status'],
            $rows, 'leave-report'
        );
    }

    public function payroll(Request $request)
    {
        $from = $request->input('from') ?: now()->startOfYear()->toDateString();
        $to = $request->input('to') ?: now()->endOfYear()->toDateString();

        $rows = DB::table('payrolls')
            ->join('employees', 'employees.id', '=', 'payrolls.employee_id')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->whereBetween('payrolls.period_start', [$from, $to])
            ->when($request->status, fn ($q, $s) => $q->where('payrolls.status', $s))
            ->orderBy('payrolls.period_start')
            ->orderBy('users.name')
            ->select(
                'employees.employee_no', 'users.name', 'departments.name as department',
                'payrolls.period_start', 'payrolls.period_end', 'payrolls.basic_salary',
                'payrolls.allowances', 'payrolls.deductions', 'payrolls.net_pay', 'payrolls.status'
            )
            ->get()
            ->map(fn ($r) => [
                $r->employee_no, $r->name, $r->department,
                $r->period_start . ' to ' . $r->period_end,
                number_format($r->basic_salary, 2), number_format($r->allowances, 2),
                number_format($r->deductions, 2), number_format($r->net_pay, 2), ucfirst($r->status),
            ]);

        return $this->output(
            $request, "Payroll Summary ($from to $to)",
            ['Emp. No.', 'Name', 'Department', 'Period', 'Basic', 'Allowances', 'Deductions', 'Net pay', 'Status'],
            $rows, 'payroll-summary'
        );
    }

    public function departments(Request $request)
    {
        $rows = DB::table('departments')
            ->leftJoin('employees', 'employees.department_id', '=', 'departments.id')
            ->groupBy('departments.id', 'departments.name')
            ->orderBy('departments.name')
            ->select(
                'departments.name',
                DB::raw('COUNT(employees.id) as total'),
                DB::raw("COALESCE(SUM(employees.status = 'active'), 0) as active_count"),
                DB::raw('COALESCE(SUM(employees.salary), 0) as salary_total')
            )
            ->get()
            ->map(fn ($r) => [$r->name, $r->total, $r->active_count, number_format($r->salary_total, 2)]);

        return $this->output(
            $request, 'Department Headcount Summary',
            ['Department', 'Employees', 'Active', 'Total monthly salary'],
            $rows, 'department-summary'
        );
    }

    // Shows a printable page, or downloads CSV when ?export=csv
    private function output(Request $request, string $title, array $headings, $rows, string $filename)
    {
        if ($request->get('export') === 'csv') {
            return response()->streamDownload(function () use ($headings, $rows) {
                $out = fopen('php://output', 'w');
                fputcsv($out, $headings);
                foreach ($rows as $row) {
                    fputcsv($out, $row);
                }
                fclose($out);
            }, $filename . '-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
        }

        return view('reports.table', compact('title', 'headings', 'rows'));
    }
}