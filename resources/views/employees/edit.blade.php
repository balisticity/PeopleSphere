@extends('layouts.app')
@section('title', 'Edit ' . $employee->user->name)

@section('content')
<div class="card">
    <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('employees._form')
        <div class="actions">
            <button class="btn">Save changes</button>
            <a href="{{ route('employees.show', $employee) }}">Cancel</a>
        </div>
    </form>
</div>
@endsection