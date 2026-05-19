<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = ['student_id', 'subject', 'marks', 'attendance', 'quiz_score', 'assignment_score', 'term'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
