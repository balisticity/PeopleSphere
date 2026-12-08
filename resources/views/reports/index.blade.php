@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<p class="muted">Choose filters, then <strong>View / Print</strong> (use the browser's Print → Save as PDF) or <strong>Export CSV</strong> (opens in Excel).</p>

<div class="grid-3">

    <div class="card">
        <h3>Employee masterlist</h3>
        <form method="GET" action="{{ route('reports.employees') }}">
            <div class="form-grid">
                <div class="field">
                    <label>Department</label>
                    <select name="department">
                        <option value="">All</option>
                        @foreach ($departments as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        <option value="active">Active</option>
                        <option value="on_leave">On leave</option>
                        <option value="terminated">Terminated</option>
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn">View / Print</button>
                <button class="btn btn-light" name="export" value="csv">Export CSV</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Attendance report</h3>
        <form method="GET" action="{{ route('reports.attendance') }}">
            <div class="form-grid">
                <div class="field"><label>From</label><input type="date" name="from" value="{{ now()->startOfMonth()->toDateString() }}"></div>
                <div class="field"><label>To</label><input type="date" name="to" value="{{ now()->toDateString() }}"></div>
                <div class="field">
                    <label>Department</label>
                    <select name="department">
                        <option value="">All</option>
                        @foreach ($departments as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn">View / Print</button>
                <button class="btn btn-light" name="export" value="csv">Export CSV</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Leave report</h3>
        <form method="GET" action="{{ route('reports.leaves') }}">
            <div class="form-grid">
                <div class="field"><label>From</label><input type="date" name="from" value="{{ now()->startOfYear()->toDateString() }}"></div>
                <div class="field"><label>To</label><input type="date" name="to" value="{{ now()->endOfYear()->toDateString() }}"></div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn">View / Print</button>
                <button class="btn btn-light" name="export" value="csv">Export CSV</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Payroll summary</h3>
        <form method="GET" action="{{ route('reports.payroll') }}">
            <div class="form-grid">
                <div class="field"><label>From</label><input type="date" name="from" value="{{ now()->startOfYear()->toDateString() }}"></div>
                <div class="field"><label>To</label><input type="date" name="to" value="{{ now()->endOfYear()->toDateString() }}"></div>
                <div class="field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        <option value="draft">Draft</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn">View / Print</button>
                <button class="btn btn-light" name="export" value="csv">Export CSV</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Department headcount</h3>
        <form method="GET" action="{{ route('reports.departments') }}">
            <p class="muted">Employees, active staff and salary total per department.</p>
            <div class="actions">
                <button class="btn">View / Print</button>
                <button class="btn btn-light" name="export" value="csv">Export CSV</button>
            </div>
        </form>
    </div>
</div>
@endsection