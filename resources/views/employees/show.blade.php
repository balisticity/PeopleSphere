@extends('layouts.app')
@section('title', $employee->user->name)

@section('content')
<div class="card">
    <div style="display:flex; gap:20px; flex-wrap:wrap; align-items:flex-start">
        @if ($employee->photo_url)
            <img class="avatar-lg" src="{{ $employee->photo_url }}" alt="Photo">
        @else
            <span class="initials avatar-lg">{{ strtoupper(substr($employee->user->name, 0, 1)) }}</span>
        @endif

        <dl class="details" style="flex:1">
            <dt>Employee No.</dt><dd>{{ $employee->employee_no }}</dd>
            <dt>Email</dt><dd>{{ $employee->user->email }}</dd>
            <dt>Role</dt><dd>{{ strtoupper($employee->user->role) }}</dd>
            <dt>Account</dt><dd>{{ $employee->user->is_active ? 'Enabled' : 'Disabled' }}</dd>
            <dt>Department</dt><dd>{{ $employee->department->name ?? '—' }}</dd>
            <dt>Position</dt><dd>{{ $employee->position }}</dd>
            <dt>Phone</dt><dd>{{ $employee->phone ?? '—' }}</dd>
            <dt>Address</dt><dd>{{ $employee->address ?? '—' }}</dd>
            <dt>Birth date</dt><dd>{{ $employee->birth_date?->format('M d, Y') ?? '—' }}</dd>
            <dt>Hire date</dt><dd>{{ $employee->hire_date->format('M d, Y') }}</dd>
            <dt>Salary</dt><dd>₱{{ number_format($employee->salary, 2) }}</dd>
            <dt>Status</dt><dd>{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</dd>
        </dl>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('employees.edit', $employee) }}">Edit</a>
        <a href="{{ route('employees.index') }}">← Back to list</a>
    </div>
</div>

<div class="card">
    <h3>Documents (201 file)</h3>

    <form method="POST" action="{{ route('documents.store', $employee) }}" enctype="multipart/form-data" class="filters">
        @csrf
        <input type="text" name="title" placeholder="Document title (e.g. Resume)" value="{{ old('title') }}">
        <input type="file" name="file">
        <button class="btn">Upload</button>
    </form>
    @error('title') <p class="error">{{ $message }}</p> @enderror
    @error('file')  <p class="error">{{ $message }}</p> @enderror
    <p class="muted">Allowed: PDF, DOC, DOCX, JPG, PNG · max 5 MB</p>

    <table>
        <thead><tr><th>Title</th><th>File</th><th>Uploaded</th><th></th></tr></thead>
        <tbody>
        @forelse ($employee->documents as $doc)
            <tr>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->original_name }}</td>
                <td>{{ $doc->created_at->format('M d, Y') }}</td>
                <td class="right">
                    <a href="{{ route('documents.download', $doc) }}">Download</a>
                    <form class="inline" method="POST" action="{{ route('documents.destroy', $doc) }}"
                          onsubmit="return confirm('Delete this document?')">
                        @csrf @method('DELETE')
                        <button class="link-btn link-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">No documents uploaded.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection