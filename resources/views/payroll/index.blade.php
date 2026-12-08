@extends('layouts.app')
@section('title', $isManager ? 'Payroll Records' : 'My Payslips')

@section('content')
@if ($isManager)
    <div class="card">
        <div class="page-head">
            <h3 style="margin:0">Actions</h3>
            <a class="btn" href="{{ route('payroll.create') }}">+ New payroll record</a>
        </div>
        <form method="POST" action="{{ route('payroll.generate') }}" class="filters">
            @csrf
            <input type="month" name="month" value="{{ now()->format('Y-m') }}">
            <button class="btn btn-light">Generate payroll for all active employees</button>
        </form>
        @error('month') <p class="error">{{ $message }}</p> @enderror
    </div>
@endif

<div class="card">
    <form method="GET" class="filters">
        @if ($isManager)
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search employee name">
        @endif
        <input type="month" name="month" value="{{ request('month') }}">
        @if ($isManager)
            <select name="status">
                <option value="">All statuses</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                <option value="paid" @selected(request('status') === 'paid')>Paid</option>
            </select>
        @endif
        <button class="btn">Filter</button>
        <a class="btn btn-light" href="{{ route('payroll.index') }}">Reset</a>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr>
            @if ($isManager) <th>Employee</th> @endif
            <th>Period</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net pay</th><th>Status</th><th></th>
        </tr></thead>
        <tbody>
        @forelse ($payrolls as $p)
            <tr>
                @if ($isManager)
                    <td><strong>{{ $p->employee->user->name }}</strong><br>
                        <span class="muted">{{ $p->employee->department->name ?? '' }}</span></td>
                @endif
                <td>{{ $p->period_start->format('M d') }} – {{ $p->period_end->format('M d, Y') }}</td>
                <td>₱{{ number_format($p->basic_salary, 2) }}</td>
                <td>₱{{ number_format($p->allowances, 2) }}</td>
                <td>₱{{ number_format($p->deductions, 2) }}</td>
                <td><strong>₱{{ number_format($p->net_pay, 2) }}</strong></td>
                <td><x-status-pill :status="$p->status" /></td>
                <td class="right">
                    <a href="{{ route('payroll.show', $p) }}">Payslip</a>
                    @if ($isManager)
                        <a href="{{ route('payroll.edit', $p) }}">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form class="inline" method="POST" action="{{ route('payroll.destroy', $p) }}"
                                  onsubmit="return confirm('Delete this payroll record?')">
                                @csrf @method('DELETE')
                                <button class="link-btn link-danger">Delete</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted" style="text-align:center">No payroll records.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $payrolls->links() }}
@endsection