<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_code',
        'class',
        'department',
        'phone',
        'category',
        'avg_attendance',
        'avg_marks',
        'avg_quiz',
        'assignment_completion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function performances()
    {
        return $this->hasMany(Performance::class);
    }

    public function remedialPlans()
    {
        return $this->hasMany(RemedialPlan::class);
    }

    public function tasks()
    {
        return $this->hasMany(LearningTask::class);
    }

    public function weakSubjects()
    {
        return $this->performances()
            ->where(function ($query) {
                $query->where('marks', '<', 40)
                    ->orWhere('quiz_score', '<', 40)
                    ->orWhere('assignment_score', '<', 50);
            });
    }

    public function suggestions(): array
    {
        $suggestions = [];

        if ($this->avg_attendance < 60) {
            $suggestions[] = 'Attend at least four focused sessions this week and ask the teacher for missed-topic notes.';
        }

        if ($this->avg_marks < 40) {
            $suggestions[] = 'Spend 25 minutes daily on fundamentals, then solve five practice questions from the weakest subject.';
        }

        if ($this->avg_quiz < 40) {
            $suggestions[] = 'Retake short concept quizzes after every study block to strengthen recall.';
        }

        if ($this->assignment_completion < 50) {
            $suggestions[] = 'Break pending assignments into small daily tasks and submit one section at a time.';
        }

        return $suggestions ?: ['Keep your learning rhythm steady with daily revision and weekly self checks.'];
    }

    public function updateCategory()
    {
        $marks = $this->performances()->avg('marks') ?? $this->avg_marks;
        $attendance = $this->performances()->avg('attendance') ?? $this->avg_attendance;
        $quiz = $this->performances()->avg('quiz_score') ?? $this->avg_quiz;
        $assignment = $this->performances()->avg('assignment_score') ?? $this->assignment_completion;

        $hasRiskRecord = $this->performances()
            ->where(function ($query) {
                $query->where('attendance', '<', 60)
                    ->orWhere('marks', '<', 40)
                    ->orWhere('quiz_score', '<', 40)
                    ->orWhere('assignment_score', '<', 50);
            })
            ->exists();

        if ($hasRiskRecord || $attendance < 60 || $marks < 40 || $quiz < 40 || $assignment < 50) {
            $this->category = 'Slow Learner';
        } elseif ($marks >= 80 && $attendance >= 85 && $quiz >= 75 && $assignment >= 80) {
            $this->category = 'Advanced Learner';
        } else {
            $this->category = 'Average Learner';
        }

        $this->avg_marks = $marks;
        $this->avg_attendance = $attendance;
        $this->avg_quiz = $quiz;
        $this->assignment_completion = $assignment;
        $this->save();
    }
}
