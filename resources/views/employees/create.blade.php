@extends('layouts.app')
@section('title', 'Add employee / create account')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
        @csrf
        @include('employees._form')
        <div class="actions">
            <button class="btn">Create account</button>
            <a href="{{ route('employees.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection