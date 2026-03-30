<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['student_id', 'course_code', 'course_name', 'lecturer', 'day', 'time', 'hall'];
}
