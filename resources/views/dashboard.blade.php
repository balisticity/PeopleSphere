@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@if ($user->employee)
<div class="card">
    <h3>Today's attendance – {{ now()->format('l, M d, Y') }}</h3>

    @if (!$todayAttendance)
        <p class="muted">You have not timed in yet.</p>
        <form method="POST" action="{{ route('attendance.in') }}">
            @csrf
            <button class="btn">Time In</button>
        </form>
    @elseif (!$todayAttendance->time_out)
        <p>Timed in at <strong>{{ $todayAttendance->time_in->format('h:i A') }}</strong>
           · Working: {{ $todayAttendance->worked }}</p>
        <form method="POST" action="{{ route('attendance.out') }}">
            @csrf
            <button class="btn">Time Out</button>
        </form>
    @else
        <p>In: <strong>{{ $todayAttendance->time_in->format('h:i A') }}</strong>
           · Out: <strong>{{ $todayAttendance->time_out->format('h:i A') }}</strong>
           · Total: {{ $todayAttendance->worked }}</p>
        <p class="muted">You are done for today.</p>
    @endif
</div>
@endif

<div class="card">
    <h3>Welcome, {{ $user->name }}!</h3>
    <p class="muted">
        {{ ucfirst($user->role) }}
        @if ($user->employee)
            · {{ $user->employee->position }} · {{ $user->employee->department->name ?? 'No department' }}
        @endif
    </p>
</div>

@if ($user->role !== 'employee')
    <div class="grid-3">
        <div class="card stat"><div class="label">Total employees</div><div class="value">{{ $totalEmployees }}</div></div>
        <div class="card stat"><div class="label">Active employees</div><div class="value">{{ $activeEmployees }}</div></div>
        <div class="card stat"><div class="label">Present today</div><div class="value">{{ $presentToday }}</div></div>
        <div class="card stat"><div class="label">On leave today</div><div class="value">{{ $onLeaveToday }}</div></div>
        <div class="card stat"><div class="label">Pending leave requests</div><div class="value">{{ $pendingLeaves }}</div></div>
        <div class="card stat"><div class="label">Payroll this month</div><div class="value">₱{{ number_format($monthPayroll, 2) }}</div></div>
    </div>

    <div class="card table-wrap">
        <h3>Employees per department</h3>
        <table>
            <thead><tr><th>Department</th><th>Employees</th></tr></thead>
            <tbody>
            @foreach ($departments as $d)
                <tr>
                    <td><a href="{{ route('employees.index', ['department' => $d->id]) }}">{{ $d->name }}</a></td>
                    <td>{{ $d->employees_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card table-wrap">
        <h3>Recent leave requests</h3>
        <table>
            <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($recentLeaves as $l)
                <tr>
                    <td>{{ $l->employee->user->name }}</td>
                    <td>{{ ucfirst($l->type) }}</td>
                    <td>{{ $l->start_date->format('M d') }} – {{ $l->end_date->format('M d, Y') }}</td>
                    <td><x-status-pill :status="$l->status" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No leave requests yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@else
    @if ($user->employee)
        <div class="card">
            <h3>My details</h3>
            <dl class="details">
                <dt>Employee No.</dt><dd>{{ $user->employee->employee_no }}</dd>
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                <dt>Phone</dt><dd>{{ $user->employee->phone ?? '—' }}</dd>
                <dt>Hire date</dt><dd>{{ $user->employee->hire_date->format('M d, Y') }}</dd>
                <dt>Status</dt><dd>{{ ucfirst(str_replace('_', ' ', $user->employee->status)) }}</dd>
            </dl>
        </div>
    @endif

    <div class="card">
        <h3>Latest payslip</h3>
        @if ($latestPayslip)
            <p>{{ $latestPayslip->period_start->format('M d') }} – {{ $latestPayslip->period_end->format('M d, Y') }}:
               <strong>₱{{ number_format($latestPayslip->net_pay, 2) }}</strong>
               · <a href="{{ route('payroll.show', $latestPayslip) }}">View payslip</a></p>
        @else
            <p class="muted">No payslip available yet.</p>
        @endif
    </div>

    <div class="card">
        <div class="page-head">
            <h3 style="margin:0">My recent leave requests</h3>
            <a class="btn" href="{{ route('leaves.create') }}">+ New request</a>
        </div>
        @forelse ($myLeaves as $l)
            <p>
                {{ ucfirst($l->type) }}: {{ $l->start_date->format('M d') }} – {{ $l->end_date->format('M d, Y') }}
                <x-status-pill :status="$l->status" />
            </p>
        @empty
            <p class="muted">No leave requests yet.</p>
        @endforelse
    </div>
@endif
@endsection