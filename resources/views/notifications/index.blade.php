@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<form method="POST" action="{{ route('notifications.readAll') }}" style="margin-bottom:16px">
    @csrf
    <button class="btn btn-light">Mark all as read</button>
</form>

<div class="card">
    @forelse ($notifications as $n)
        <p class="notif {{ $n->read_at ? '' : 'notif-unread' }}">
            <a href="{{ route('notifications.open', $n->id) }}">{{ $n->data['message'] ?? 'Notification' }}</a><br>
            <span class="muted">{{ $n->created_at->diffForHumans() }}</span>
        </p>
    @empty
        <p class="muted">No notifications.</p>
    @endforelse
</div>

{{ $notifications->links() }}
@endsection