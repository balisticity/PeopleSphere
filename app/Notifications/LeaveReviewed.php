<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Notifications\Notification;

class LeaveReviewed extends Notification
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
        $l = $this->leave;

        return [
            'message' => 'Your ' . $l->type . ' leave request (' . $l->start_date->format('M d') . ' – '
                . $l->end_date->format('M d, Y') . ') was ' . $l->status . '.',
            'url' => route('leaves.index'),
        ];
    }
}