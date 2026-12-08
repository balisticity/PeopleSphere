@extends('layouts.app')
@section('title', 'Edit payroll record')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('payroll.update', $payroll) }}">
        @csrf @method('PUT')
        @include('payroll._form')
        <div class="actions">
            <button class="btn">Save changes</button>
            <a href="{{ route('payroll.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection