@extends('layouts.app')
@section('title', 'Employees')

@php
    // builds a sortable column header link
    $sortLink = function ($col, $label) use ($sort, $dir) {
        $next = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        $arrow = $sort === $col ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';

        return '<a href="' . e(request()->fullUrlWithQuery(['sort' => $col, 'dir' => $next])) . '">' . e($label) . $arrow . '</a>';
    };
@endphp

@section('content')
@if (auth()->user()->isAdmin())
    <p><a class="btn" href="{{ route('employees.create') }}">+ Add employee / create account</a></p>
@endif

<div class="card">
    <form method="GET" class="filters">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, no., position">
        <select name="department">
            <option value="">All departments</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(request('department') == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
        <select name="status">
            <option value="">All statuses</option>
            @foreach (['active' => 'Active', 'on_leave' => 'On leave', 'terminated' => 'Terminated'] as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn">Filter</button>
        <a class="btn btn-light" href="{{ route('employees.index') }}">Reset</a>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr>
            <th>{!! $sortLink('employee_no', 'No.') !!}</th>
            <th>{!! $sortLink('name', 'Name') !!}</th>
            <th>Department</th>
            <th>Position</th>
            <th>Role</th>
            <th>{!! $sortLink('hire_date', 'Hired') !!}</th>
            <th>{!! $sortLink('status', 'Status') !!}</th>
            <th></th>
        </tr></thead>
        <tbody>
        @forelse ($employees as $e)
            <tr>
                <td>{{ $e->employee_no }}</td>
                <td>
                    @if ($e->photo_url)
                        <img class="avatar" src="{{ $e->photo_url }}" alt="">
                    @else
                        <span class="initials">{{ strtoupper(substr($e->user->name, 0, 1)) }}</span>
                    @endif
                    <strong>{{ $e->user->name }}</strong>
                    @unless ($e->user->is_active) <span class="pill pill-rejected">disabled</span> @endunless
                </td>
                <td>{{ $e->department->name ?? '—' }}</td>
                <td>{{ $e->position }}</td>
                <td>{{ strtoupper($e->user->role) }}</td>
                <td>{{ $e->hire_date->format('M d, Y') }}</td>
                <td><x-status-pill :status="$e->status" /></td>
                <td class="right">
                    <a href="{{ route('employees.show', $e) }}">View</a>
                    <a href="{{ route('employees.edit', $e) }}">Edit</a>
                    @if (auth()->user()->isAdmin())
                        <form class="inline" method="POST" action="{{ route('employees.destroy', $e) }}"
                              onsubmit="return confirm('Delete this account permanently?')">
                            @csrf @method('DELETE')
                            <button class="link-btn link-danger">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted" style="text-align:center">No employees found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $employees->links() }}
@endsection