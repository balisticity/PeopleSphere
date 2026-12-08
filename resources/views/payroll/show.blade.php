@extends('layouts.app')
@section('title', 'Payslip')

@section('content')
<div class="card">
    <h2 style="margin:0">PeopleSphere</h2>
    <p class="muted">Payslip · {{ $payroll->period_start->format('M d') }} – {{ $payroll->period_end->format('M d, Y') }}</p>

    <dl class="details">
        <dt>Employee</dt><dd>{{ $payroll->employee->user->name }} ({{ $payroll->employee->employee_no }})</dd>
        <dt>Department</dt><dd>{{ $payroll->employee->department->name ?? '—' }}</dd>
        <dt>Position</dt><dd>{{ $payroll->employee->position }}</dd>
        <dt>Status</dt><dd>{{ ucfirst($payroll->status) }} {{ $payroll->paid_at ? '· paid ' . $payroll->paid_at->format('M d, Y') : '' }}</dd>
    </dl>

    <table style="margin-top:16px">
        <tr><td>Basic salary</td><td class="right">₱{{ number_format($payroll->basic_salary, 2) }}</td></tr>
        <tr><td>Allowances</td><td class="right">₱{{ number_format($payroll->allowances, 2) }}</td></tr>
        <tr><td>Deductions</td><td class="right">− ₱{{ number_format($payroll->deductions, 2) }}</td></tr>
        <tr><td><strong>Net pay</strong></td><td class="right"><strong>₱{{ number_format($payroll->net_pay, 2) }}</strong></td></tr>
    </table>

    @if ($payroll->remarks) <p class="muted">Remarks: {{ $payroll->remarks }}</p> @endif

    <div class="actions no-print">
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
        <a href="{{ route('payroll.index') }}">← Back</a>
    </div>
</div>
@endsection