<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['employee_id', 'date', 'time_in', 'time_out'];

    protected $casts = [
        'date' => 'date',
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // e.g. "7h 32m"
    public function getWorkedAttribute(): ?string
    {
        if (!$this->time_in) {
            return null;
        }

        $end = $this->time_out ?? now();
        $minutes = (int) abs($this->time_in->diffInMinutes($end));

        return intdiv($minutes, 60) . 'h ' . ($minutes % 60) . 'm';
    }
}