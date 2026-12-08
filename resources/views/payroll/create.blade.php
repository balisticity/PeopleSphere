@extends('layouts.app')
@section('title', 'New payroll record')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('payroll.store') }}">
        @csrf
        @include('payroll._form')
        <div class="actions">
            <button class="btn">Save</button>
            <a href="{{ route('payroll.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection