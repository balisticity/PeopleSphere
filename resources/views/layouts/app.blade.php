<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') – {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/peoplesphere.css') }}">
</head>
<body>
@php
    $me = auth()->user();
    $isManager = in_array($me->role, ['admin', 'hr']);
    $unread = $me->unreadNotifications()->count();
@endphp

<header class="topbar">
    <div class="brand">PeopleSphere</div>

    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

        @if ($isManager)
            <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">Employees</a>
        @endif

        @if ($me->isAdmin())
            <a href="{{ route('departments.index') }}" class="{{ request()->routeIs('departments.*') ? 'active' : '' }}">Departments</a>
        @endif

        @if ($isManager)
            <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">Attendance</a>
        @endif

        <a href="{{ route('leaves.index') }}" class="{{ request()->routeIs('leaves.*') ? 'active' : '' }}">Leave Requests</a>
        <a href="{{ route('payroll.index') }}" class="{{ request()->routeIs('payroll.*') ? 'active' : '' }}">{{ $isManager ? 'Payroll' : 'My Payslips' }}</a>

        @if ($isManager)
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
        @endif

        <a href="{{ route('account.edit') }}" class="{{ request()->routeIs('account.*') ? 'active' : '' }}">My Account</a>
    </nav>

    <div class="user">
        <a href="{{ route('notifications.index') }}" class="bell" title="Notifications">🔔
            @if ($unread) <span class="badge badge-red">{{ $unread }}</span> @endif
        </a>
        <span>{{ $me->name }}</span>
        <span class="badge">{{ strtoupper($me->role) }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light">Log out</button>
        </form>
    </div>
</header>

<main class="container">
    <x-flash />

    @yield('content')
</main>

<script>
    // keeps the user "online" while a tab is open
    setInterval(function () {
        fetch('{{ route('heartbeat') }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        });
    }, 120000);
</script>
</body>
</html>