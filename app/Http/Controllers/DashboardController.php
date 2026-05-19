<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\LearningTask;
use App\Models\Performance;
use App\Models\RemedialPlan;
use App\Models\Student;
use App\Models\SystemActivity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Support\SchoolCatalog;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => $this->admin(),
            'teacher' => $this->teacher(),
            default => $this->student(),
        };
    }

    private function admin()
    {
        $stats = [
            'total_users' => User::count(),
            'total_students' => Student::count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'slow_learners' => Student::where('category', 'Slow Learner')->count(),
            'all_users' => User::latest()->take(12)->get(),
            'activities' => SystemActivity::with('user')->latest()->take(8)->get(),
            'category_labels' => ['Slow Learner', 'Average Learner', 'Advanced Learner'],
            'category_values' => [
                Student::where('category', 'Slow Learner')->count(),
                Student::where('category', 'Average Learner')->count(),
                Student::where('category', 'Advanced Learner')->count(),
            ],
        ];

        return view('dashboards.admin', compact('stats'));
    }

    private function teacher()
    {
        $teacherSubjects = SchoolCatalog::subjectsFor(Auth::user());
        $students = Student::with(['user', 'performances', 'tasks'])->latest()->get();
        $subjectAverages = Performance::query()
            ->select('subject', DB::raw('avg(marks) as average_marks'))
            ->whereIn('subject', $teacherSubjects)
            ->groupBy('subject')
            ->orderBy('subject')
            ->get();

        $stats = [
            'total_students' => $students->count(),
            'slow_learners' => $students->where('category', 'Slow Learner')->count(),
            'avg_attendance' => round((float) Student::avg('avg_attendance'), 1),
            'avg_marks' => round((float) Student::avg('avg_marks'), 1),
            'avg_quiz' => round((float) Student::avg('avg_quiz'), 1),
            'slow_students_list' => $students->where('category', 'Slow Learner'),
            'all_students' => $students,
            'assignments' => Assignment::latest()->take(8)->get(),
            'remedial' => RemedialPlan::with('student.user')->latest()->take(8)->get(),
            'subject_labels' => $subjectAverages->pluck('subject'),
            'subject_values' => $subjectAverages->pluck('average_marks')->map(fn ($value) => round((float) $value, 1)),
            'teacher_subjects' => $teacherSubjects,
        ];

        return view('dashboards.teacher', compact('stats'));
    }

    private function student()
    {
        $student = Auth::user()->student()->with(['performances', 'remedialPlans', 'tasks'])->first();

        if (! $student) {
            return view('dashboards.student-empty');
        }

        $student->load(['performances', 'remedialPlans', 'tasks']);
        $assignments = Assignment::latest()->take(5)->get();
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->take(5)->get();

        return view('dashboards.student', compact('student', 'assignments', 'notifications'));
    }
}
