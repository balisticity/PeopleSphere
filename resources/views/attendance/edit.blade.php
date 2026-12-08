@extends('layouts.app')
@section('title', 'Edit attendance')

@section('content')
<div class="card">
    <p><strong>{{ $attendance->employee->user->name }}</strong> – {{ $attendance->date->format('l, M d, Y') }}</p>

    <form method="POST" action="{{ route('attendance.update', $attendance) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label>Time in</label>
                <input type="datetime-local" name="time_in" value="{{ old('time_in', $attendance->time_in?->format('Y-m-d\TH:i')) }}">
                @error('time_in') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>Time out</label>
                <input type="datetime-local" name="time_out" value="{{ old('time_out', $attendance->time_out?->format('Y-m-d\TH:i')) }}">
                @error('time_out') <p class="error">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="actions">
            <button class="btn">Save</button>
            <a href="{{ route('attendance.index', ['date' => $attendance->date->toDateString()]) }}">Cancel</a>
        </div>
    </form>
</div>
@endsection