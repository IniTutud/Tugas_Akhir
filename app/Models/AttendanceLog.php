<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    protected $fillable = [
        'student_id',
        'attendance_date',
        'attendance_time',
        'status',
        'captured_front',
        'captured_right',
        'captured_left',
        'match_score_front',
        'match_score_right',
        'match_score_left',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}