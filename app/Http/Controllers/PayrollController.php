<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isManager = in_array($user->role, ['admin', 'hr']);

        $payrolls = Payroll::with('employee.user', 'employee.department')
            // employees only see their own PAID payslips
            ->when(!$isManager, fn ($q) => $q->where('employee_id', optional($user->employee)->id)->where('status', 'paid'))
            ->when($isManager && $request->q, function ($q, $s) {
                $q->whereHas('employee.user', fn ($u) => $u->where('name', 'like', "%$s%"));
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->month, fn ($q, $m) => $q->whereRaw("DATE_FORMAT(period_start, '%Y-%m') = ?", [$m]))
            ->latest('period_start')
            ->paginate(10)
            ->withQueryString();

        return view('payroll.index', compact('payrolls', 'isManager'));
    }

    public function show(Payroll $payroll)
    {
        Gate::authorize('view', $payroll); // PayrollPolicy

        $payroll->load('employee.user', 'employee.department');

        return view('payroll.show', compact('payroll'));
    }

    public function create()
    {
        $employees = $this->employeeList();

        return view('payroll.create', compact('employees'));
    }

    public function store(PayrollRequest $request)
    {
        Payroll::create($this->prepare($request->validated()) + ['created_by' => $request->user()->id]);

        return redirect()->route('payroll.index')->with('success', 'Payroll record created.');
    }

    public function edit(Payroll $payroll)
    {
        $employees = $this->employeeList();

        return view('payroll.edit', compact('payroll', 'employees'));
    }

    public function update(PayrollRequest $request, Payroll $payroll)
    {
        $payroll->update($this->prepare($request->validated(), $payroll));

        return redirect()->route('payroll.index')->with('success', 'Payroll record updated.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return back()->with('success', 'Payroll record deleted.');
    }

    // Generate draft payroll for ALL active employees for a month (DB transaction)
    public function generate(Request $request)
    {
        $request->validate(['month' => 'required|date_format:Y-m']);

        $start = Carbon::parse($request->month . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $created = 0;

        DB::transaction(function () use ($start, $end, $request, &$created) {
            foreach (Employee::where('status', 'active')->get() as $emp) {
                $payroll = Payroll::firstOrCreate(
                    ['employee_id' => $emp->id, 'period_start' => $start->toDateString()],
                    [
                        'period_end' => $end->toDateString(),
                        'basic_salary' => $emp->salary,
                        'allowances' => 0,
                        'deductions' => 0,
                        'net_pay' => $emp->salary,
                        'status' => 'draft',
                        'created_by' => $request->user()->id,
                    ]
                );

                if ($payroll->wasRecentlyCreated) {
                    $created++;
                }
            }
        });

        return redirect()->route('payroll.index')
            ->with('success', "Generated $created draft payroll record(s) for " . $start->format('F Y') . '.');
    }

    private function employeeList()
    {
        return Employee::with('user')
            ->where('status', '!=', 'terminated')
            ->get()
            ->sortBy(fn ($e) => $e->user->name)
            ->values();
    }

    // compute net pay + paid_at
    private function prepare(array $data, ?Payroll $existing = null): array
    {
        $data['allowances'] = $data['allowances'] ?? 0;
        $data['deductions'] = $data['deductions'] ?? 0;
        $data['net_pay'] = $data['basic_salary'] + $data['allowances'] - $data['deductions'];

        if ($data['status'] === 'paid') {
            $data['paid_at'] = $existing?->paid_at ?? now();
        } else {
            $data['paid_at'] = null;
        }

        return $data;
    }
}