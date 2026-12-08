@extends('layouts.app')
@section('title', 'Departments')

@section('content')
<div class="card">
    <h3>Add department</h3>
    <form method="POST" action="{{ route('departments.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label>Description (optional)</label>
                <input type="text" name="description" value="{{ old('description') }}">
            </div>
        </div>
        <div class="actions"><button class="btn">Add department</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>Name</th><th>Description</th><th>Employees</th><th></th></tr></thead>
        <tbody>
        @foreach ($departments as $d)
            <tr>
                <td><strong>{{ $d->name }}</strong></td>
                <td>{{ $d->description }}</td>
                <td>{{ $d->employees_count }}</td>
                <td class="right">
                    <a href="{{ route('departments.edit', $d) }}">Edit</a>
                    <form class="inline" method="POST" action="{{ route('departments.destroy', $d) }}"
                          onsubmit="return confirm('Delete this department?')">
                        @csrf @method('DELETE')
                        <button class="link-btn link-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection