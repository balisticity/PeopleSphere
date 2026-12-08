@extends('layouts.app')
@section('title', 'Leave requests')

@section('content')
<p><a class="btn" href="{{ route('leaves.create') }}">+ New leave request</a></p>

<div class="card">
    <form method="GET" class="filters">
        <select name="status">
            <option value="">All statuses</option>
            @foreach (['pending', 'approved', 'rejected'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn">Filter</button>
        <a class="btn btn-light" href="{{ route('leaves.index') }}">Reset</a>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Reason</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($leaves as $l)
            <tr>
                <td>{{ $l->employee->user->name }}<br>
                    <span class="muted">{{ $l->employee->department->name ?? '' }}</span></td>
                <td>{{ ucfirst($l->type) }}</td>
                <td>{{ $l->start_date->format('M d') }} – {{ $l->end_date->format('M d, Y') }}</td>
                <td>{{ $l->reason }}</td>
                <td><x-status-pill :status="$l->status" /></td>
                <td class="right">
                    @if ($l->status === 'pending' && in_array(auth()->user()->role, ['admin', 'hr']))
                        <form class="inline" method="POST" action="{{ route('leaves.review', $l) }}">
                            @csrf @method('PATCH')
                            <button name="status" value="approved" class="link-btn link-ok">Approve</button>
                            <button name="status" value="rejected" class="link-btn link-danger" style="margin-left:10px">Reject</button>
                        </form>
                    @endif

                    @if (($l->employee->user_id === auth()->id() && $l->status === 'pending') || auth()->user()->isAdmin())
                        <form class="inline" method="POST" action="{{ route('leaves.destroy', $l) }}"
                              onsubmit="return confirm('Remove this leave request?')">
                            @csrf @method('DELETE')
                            <button class="link-btn link-danger">{{ $l->status === 'pending' ? 'Cancel' : 'Delete' }}</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted" style="text-align:center">No leave requests.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $leaves->links() }}
@endsection