<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Performance;
use App\Models\Student;
use App\Models\RemedialPlan;
use App\Support\SchoolCatalog;
use Illuminate\Validation\Rule;

class PerformanceController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $request->validate([
            'subject' => ['required', Rule::in(SchoolCatalog::subjectsFor($request->user()))],
            'marks' => 'required|numeric|min:0|max:100',
            'attendance' => 'required|numeric|min:0|max:100',
            'quiz_score' => 'required|numeric|min:0|max:100',
            'assignment_score' => 'required|numeric|min:0|max:100',
            'term' => 'required|string|max:255',
        ]);

        Performance::create([
            'student_id' => $student->id,
            'subject' => $request->subject,
            'marks' => $request->marks,
            'attendance' => $request->attendance,
            'quiz_score' => $request->quiz_score,
            'assignment_score' => $request->assignment_score,
            'term' => $request->term,
        ]);

        // Update Student Category based on new data
        $student->updateCategory();

        // If slow learner, ensure a remedial plan exists
        if ($student->category === 'Slow Learner') {
            RemedialPlan::firstOrCreate(
                ['student_id' => $student->id, 'subject' => $request->subject],
                [
                    'weaknesses' => 'Low performance signals in ' . $request->subject . '.',
                    'recommendations' => 'Use visual notes, peer learning, short quizzes, and teacher-guided practice.',
                    'resources' => 'https://www.youtube.com/results?search_query=' . urlencode($request->subject . ' for beginners'),
                    'status' => 'Pending',
                ]
            );
        }

        return redirect()->back()->with('success', 'Performance updated and analysis complete!');
    }
}
