@php $p = $payroll ?? null; @endphp

<div class="form-grid">
    <div class="field full">
        <label>Employee</label>
        <select name="employee_id" id="employee_id">
            <option value="">— choose —</option>
            @foreach ($employees as $e)
                <option value="{{ $e->id }}" data-salary="{{ $e->salary }}"
                    @selected(old('employee_id', $p?->employee_id) == $e->id)>{{ $e->user->name }} ({{ $e->employee_no }})</option>
            @endforeach
        </select>
        @error('employee_id') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Period start</label>
        <input type="date" name="period_start" value="{{ old('period_start', $p?->period_start?->format('Y-m-d')) }}">
        @error('period_start') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label>Period end</label>
        <input type="date" name="period_end" value="{{ old('period_end', $p?->period_end?->format('Y-m-d')) }}">
        @error('period_end') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Basic salary</label>
        <input type="number" step="any" name="basic_salary" value="{{ old('basic_salary', $p?->basic_salary) }}">
        @error('basic_salary') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label>Allowances</label>
        <input type="number" step="any" name="allowances" value="{{ old('allowances', $p?->allowances ?? 0) }}">
        @error('allowances') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label>Deductions (tax, SSS, absences…)</label>
        <input type="number" step="any" name="deductions" value="{{ old('deductions', $p?->deductions ?? 0) }}">
        @error('deductions') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div class="field">
        <label>Status</label>
        <select name="status">
            <option value="draft" @selected(old('status', $p?->status ?? 'draft') === 'draft')>Draft</option>
            <option value="paid" @selected(old('status', $p?->status) === 'paid')>Paid (visible to employee)</option>
        </select>
    </div>
    <div class="field full">
        <label>Remarks</label>
        <textarea name="remarks" rows="2">{{ old('remarks', $p?->remarks) }}</textarea>
    </div>
</div>

<p class="muted">Net pay = basic + allowances − deductions (computed automatically).</p>

<script>
    // auto-fill basic salary when an employee is chosen
    document.getElementById('employee_id').addEventListener('change', function () {
        var salary = this.options[this.selectedIndex].dataset.salary;
        if (salary) { document.querySelector('[name=basic_salary]').value = salary; }
    });
</script>