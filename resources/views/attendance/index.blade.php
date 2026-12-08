@extends('layouts.app')
@section('title', 'Attendance Monitoring')

@section('content')
<div class="grid-3">
    <div class="card stat"><div class="label">Online now</div><div class="value">{{ $onlineCount }}</div></div>
    <div class="card stat"><div class="label">Timed in ({{ $day->format('M d, Y') }})</div><div class="value">{{ $timedIn }}</div></div>
    <div class="card stat"><div class="label">Not timed in</div><div class="value">{{ $notIn }}</div></div>
</div>

<div class="card">
    <form method="GET" class="filters">
        <input type="date" name="date" value="{{ $day->toDateString() }}">
        <select name="department">
            <option value="">All departments</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(request('department') == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
        <button class="btn">Show</button>
        <a class="btn btn-light" href="{{ route('attendance.index') }}">Today</a>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr>
            <th>Employee</th><th>Department</th><th>Online?</th>
            <th>Time in</th><th>Time out</th><th>Hours</th><th>Status</th><th></th>
        </tr></thead>
        <tbody>
        @forelse ($employees as $e)
            @php $a = $e->attendances->first(); $seen = $e->user->last_seen_at; @endphp
            <tr>
                <td><strong>{{ $e->user->name }}</strong><br><span class="muted">{{ $e->user->email }}</span></td>
                <td>{{ $e->department->name ?? '—' }}</td>
                <td>
                    @if ($e->user->isOnline())
                        <span class="pill pill-online">● Online</span>
                    @else
                        <span class="pill">Offline</span>
                        @if ($seen)<br><span class="muted">last seen {{ $seen->diffForHumans() }}</span>@endif
                    @endif
                </td>
                <td>{{ $a?->time_in?->format('h:i A') ?? '—' }}</td>
                <td>{{ $a?->time_out?->format('h:i A') ?? '—' }}</td>
                <td>{{ $a?->worked ?? '—' }}</td>
                <td>
                    @if (!$a)
                        <span class="pill pill-rejected">Not timed in</span>
                    @elseif (!$a->time_out)
                        @if ($isToday)
                            <span class="pill pill-working">Working</span>
                        @else
                            <span class="pill pill-pending">No time out</span>
                        @endif
                    @else
                        <span class="pill pill-approved">Timed out</span>
                    @endif
                </td>
                <td class="right">
                    @if ($a)
                        <a href="{{ route('attendance.edit', $a) }}">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form class="inline" method="POST" action="{{ route('attendance.destroy', $a) }}"
                                  onsubmit="return confirm('Delete this attendance record?')">
                                @csrf @method('DELETE')
                                <button class="link-btn link-danger">Delete</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted" style="text-align:center">No employees found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@if ($isToday)
    <script>setTimeout(function () { location.reload(); }, 60000);</script> {{-- auto-refresh every minute --}}
@endif
@endsection