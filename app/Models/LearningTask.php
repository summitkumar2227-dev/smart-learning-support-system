<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningTask extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'title',
        'description',
        'subject',
        'due_date',
        'status',
        'progress',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
