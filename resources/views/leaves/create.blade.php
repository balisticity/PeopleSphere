@extends('layouts.app')
@section('title', 'New leave request')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('leaves.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label>Type</label>
                <select name="type">
                    @foreach (['vacation', 'sick', 'emergency', 'other'] as $t)
                        <option value="{{ $t }}" @selected(old('type') === $t)>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Start date</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}">
                @error('start_date') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>End date</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}">
                @error('end_date') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field full">
                <label>Reason</label>
                <textarea name="reason" rows="3">{{ old('reason') }}</textarea>
            </div>
        </div>
        <div class="actions">
            <button class="btn">Submit request</button>
            <a href="{{ route('leaves.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection