<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'student_name',
        'class_code',
        'clock_type',
        'clock_time',
    ];
}
