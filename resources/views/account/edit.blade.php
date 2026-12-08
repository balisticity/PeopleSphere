@extends('layouts.app')
@section('title', 'My account')

@section('content')
<div class="card">
    <h3>My information</h3>
    <dl class="details">
        <dt>Name</dt><dd>{{ $user->name }}</dd>
        <dt>Email</dt><dd>{{ $user->email }}</dd>
        <dt>Role</dt><dd>{{ strtoupper($user->role) }}</dd>
        <dt>Department</dt><dd>{{ $user->employee->department->name ?? '—' }}</dd>
        <dt>Position</dt><dd>{{ $user->employee->position ?? '—' }}</dd>
    </dl>
</div>

<div class="card">
    <h3>Change password</h3>
    <form method="POST" action="{{ route('account.password') }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label>Current password</label>
                <input type="password" name="current_password">
                @error('current_password') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>New password</label>
                <input type="password" name="password">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>Confirm new password</label>
                <input type="password" name="password_confirmation">
            </div>
        </div>
        <div class="actions"><button class="btn">Update password</button></div>
    </form>
</div>
@endsection