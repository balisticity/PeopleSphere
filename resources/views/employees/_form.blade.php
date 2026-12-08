@php
    $e = $employee ?? null;
    $isAdmin = auth()->user()->isAdmin();

    $accountFields = [
        'name'     => ['Full name', 'text', $e?->user->name],
        'email'    => ['Email', 'email', $e?->user->email],
        'password' => [$e ? 'New password (leave blank to keep)' : 'Password', 'password', null],
    ];
    $fields = [
        'employee_no' => ['Employee No.', 'text', $e?->employee_no],
        'position'    => ['Position', 'text', $e?->position],
        'phone'       => ['Phone', 'text', $e?->phone],
        'birth_date'  => ['Birth date', 'date', $e?->birth_date?->format('Y-m-d')],
        'hire_date'   => ['Hire date', 'date', $e?->hire_date?->format('Y-m-d')],
        'salary'      => ['Salary', 'number', $e?->salary],
    ];
    $all = ($isAdmin ? $accountFields : []) + $fields;
@endphp

<div class="form-grid">
    @foreach ($all as $f => [$label, $type, $val])
        <div class="field">
            <label>{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $f }}" step="any"
                   value="{{ $type === 'password' ? '' : old($f, $val) }}">
            @error($f) <p class="error">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <div class="field">
        <label>Department</label>
        <select name="department_id">
            <option value="">— choose —</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(old('department_id', $e?->department_id) == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
        @error('department_id') <p class="error">{{ $message }}</p> @enderror
    </div>

    @if ($isAdmin)
        <div class="field">
            <label>Role</label>
            <select name="role">
                @foreach (['employee', 'hr', 'admin'] as $r)
                    <option value="{{ $r }}" @selected(old('role', $e?->user->role ?? 'employee') === $r)>{{ strtoupper($r) }}</option>
                @endforeach
            </select>
            @error('role') <p class="error">{{ $message }}</p> @enderror
        </div>
    @endif

    <div class="field">
        <label>Photo (JPG/PNG, max 2MB)</label>
        <input type="file" name="photo" accept="image/png,image/jpeg">
        @error('photo') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field full">
        <label>Address</label>
        <textarea name="address" rows="2">{{ old('address', $e?->address) }}</textarea>
    </div>

    @if ($isAdmin && $e)
        <div class="field full">
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $e->user->is_active))>
                Account enabled (untick to block this user from logging in)</label>
        </div>
    @endif
</div>