<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private const EMPLOYEE_FIELDS = [
        'department_id', 'employee_no', 'position', 'phone',
        'address', 'birth_date', 'hire_date', 'salary', 'status',
    ];

    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['name', 'employee_no', 'hire_date', 'status']) ? $request->sort : 'name';
        $dir = $request->dir === 'desc' ? 'desc' : 'asc';

        $query = Employee::with(['user', 'department'])
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('employee_no', 'like', "%$s%")
                      ->orWhere('position', 'like', "%$s%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$s%"));
                });
            })
            ->when($request->department, fn ($q, $d) => $q->where('department_id', $d))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s));

        if ($sort === 'name') {
            $query->orderByRaw('(select name from users where users.id = employees.user_id) ' . $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        $employees = $query->paginate(10)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'sort', 'dir'));
    }

    // ---- ADMIN only: create / store / destroy ----

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,hr,employee',
            'department_id' => 'required|exists:departments,id',
            'employee_no' => 'required|string|max:50|unique:employees,employee_no',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'birth_date' => 'nullable|date',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,on_leave,terminated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // auto-hashed by the model cast
                'role' => $data['role'],
                'is_active' => true,
            ]);

            $fields = Arr::only($data, self::EMPLOYEE_FIELDS);

            if ($request->hasFile('photo')) {
                $fields['photo'] = $request->file('photo')->store('photos', 'public');
            }

            $user->employee()->create($fields);
        });

        return redirect()->route('employees.index')->with('success', 'Account and employee profile created.');
    }

    public function destroy(Request $request, Employee $employee)
    {
        if ($employee->user_id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        foreach ($employee->documents as $doc) {
            Storage::delete($doc->file_path);
        }

        $employee->user->delete(); // cascades to the employee row and related records

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }

    // ---- ADMIN + HR: view / edit ----

    public function show(Employee $employee)
    {
        $employee->load(['user', 'department', 'documents']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('user');
        $departments = Department::orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $isAdmin = $request->user()->isAdmin();

        $rules = [
            'department_id' => 'required|exists:departments,id',
            'employee_no' => ['required', 'string', 'max:50', Rule::unique('employees')->ignore($employee->id)],
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'birth_date' => 'nullable|date',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,on_leave,terminated',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // Only the admin may change account data (name, email, role, password, enable/disable)
        if ($isAdmin) {
            $rules += [
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($employee->user_id)],
                'role' => 'required|in:admin,hr,employee',
                'password' => 'nullable|string|min:8',
            ];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($request, $employee, $data, $isAdmin) {
            $fields = Arr::only($data, self::EMPLOYEE_FIELDS);

            if ($request->hasFile('photo')) {
                if ($employee->photo) {
                    Storage::disk('public')->delete($employee->photo);
                }
                $fields['photo'] = $request->file('photo')->store('photos', 'public');
            }

            $employee->update($fields);

            if ($isAdmin) {
                $userData = Arr::only($data, ['name', 'email', 'role']);
                $userData['is_active'] = $request->boolean('is_active');

                // An admin cannot lock themselves out
                if ($employee->user_id === $request->user()->id) {
                    $userData['role'] = 'admin';
                    $userData['is_active'] = true;
                }

                if (!empty($data['password'])) {
                    $userData['password'] = $data['password'];
                }

                $employee->user->update($userData);
            }
        });

        return redirect()->route('employees.show', $employee)->with('success', 'Employee updated.');
    }
}