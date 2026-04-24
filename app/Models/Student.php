<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'name',
        'class_level',
        'major',
        'class_number',
        'rfid_uid',
        'photo_front',
        'photo_right',
        'photo_left',
    ];

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }
}