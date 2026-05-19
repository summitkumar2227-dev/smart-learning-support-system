<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemedialPlan extends Model
{
    protected $fillable = ['student_id', 'subject', 'weaknesses', 'recommendations', 'resources', 'status'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
