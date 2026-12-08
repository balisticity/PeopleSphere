@extends('layouts.app')
@section('title', 'Edit department')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('departments.update', $department) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $department->name) }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>Description</label>
                <input type="text" name="description" value="{{ old('description', $department->description) }}">
            </div>
        </div>
        <div class="actions">
            <button class="btn">Save</button>
            <a href="{{ route('departments.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection