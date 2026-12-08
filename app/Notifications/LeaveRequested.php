<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Notifications\Notification;

class LeaveRequested extends Notification
{
    public function __construct(public LeaveRequest $leave)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $l = $this->leave->loadMissing('employee.user');

        return [
            'message' => $l->employee->user->name . ' filed a ' . $l->type . ' leave ('
                . $l->start_date->format('M d') . ' – ' . $l->end_date->format('M d, Y') . ').',
            'url' => route('leaves.index'),
        ];
    }
}