<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\LeaveRequested;
use App\Notifications\LeaveReviewed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $leaves = LeaveRequest::with('employee.user', 'employee.department', 'reviewer')
            ->when(!in_array($user->role, ['admin', 'hr']), function ($q) use ($user) {
                $q->where('employee_id', optional($user->employee)->id);
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        return view('leaves.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:vacation,sick,emergency,other',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
        ]);

        $employee = $request->user()->employee;
        abort_if(!$employee, 403, 'No employee profile found for your account.');

        $leave = $employee->leaveRequests()->create($data);

        // Notify Admin + HR
        $managers = User::whereIn('role', ['admin', 'hr'])
            ->where('is_active', true)
            ->where('id', '!=', $request->user()->id)
            ->get();
        Notification::send($managers, new LeaveRequested($leave));

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted.');
    }

    public function review(Request $request, LeaveRequest $leave)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        $me = $request->user();
        if ($leave->employee->user_id === $me->id && !$me->isAdmin()) {
            abort(403, 'You cannot review your own request.');
        }

        $leave->update(['status' => $request->status, 'reviewed_by' => $me->id]);

        // Notify the employee
        if ($leave->employee->user_id !== $me->id) {
            $leave->employee->user->notify(new LeaveReviewed($leave));
        }

        return back()->with('success', 'Leave request ' . $request->status . '.');
    }

    // Employees can cancel their own PENDING request; admin can delete any
    public function destroy(Request $request, LeaveRequest $leave)
    {
        $user = $request->user();
        $isOwner = $leave->employee->user_id === $user->id;

        abort_unless(($isOwner && $leave->status === 'pending') || $user->isAdmin(), 403);

        $leave->delete();

        return back()->with('success', 'Leave request removed.');
    }
}