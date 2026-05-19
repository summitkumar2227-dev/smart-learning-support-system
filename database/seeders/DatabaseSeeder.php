<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\LearningTask;
use App\Models\Performance;
use App\Models\RemedialPlan;
use App\Models\Student;
use App\Models\SystemActivity;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@smartlearn.test'],
            ['name' => 'Admin Director', 'username' => 'admin', 'password' => Hash::make('password'), 'role' => 'admin', 'subjects' => null]
        );

        $teacher = User::updateOrCreate(
            ['email' => 'teacher@smartlearn.test'],
            ['name' => 'Dr. Maya Teacher', 'username' => 'teacher', 'password' => Hash::make('password'), 'role' => 'teacher', 'subjects' => ['Mathematics', 'Physics', 'English']]
        );

        $samples = [
            ['Aarav Mehta', 'aarav@smartlearn.test', 'STU1001', 'Class 10', [['Mathematics', 34, 55, 32, 40], ['Physics', 42, 58, 39, 45], ['English', 62, 70, 60, 72]]],
            ['Nisha Rao', 'nisha@smartlearn.test', 'STU1002', 'Class 10', [['Mathematics', 76, 88, 72, 82], ['Physics', 70, 84, 68, 78], ['English', 82, 90, 80, 86]]],
            ['Kabir Sen', 'kabir@smartlearn.test', 'STU1003', 'Class 10', [['Mathematics', 91, 95, 88, 94], ['Physics', 87, 92, 82, 90], ['English', 84, 89, 78, 88]]],
            ['Isha Kapoor', 'isha@smartlearn.test', 'STU1004', 'Class 11', [['Mathematics', 39, 62, 35, 48], ['Physics', 45, 65, 41, 52], ['English', 58, 72, 54, 65]]],
        ];

        foreach ($samples as [$name, $email, $code, $class, $records]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'username' => strtolower($code), 'password' => Hash::make('password'), 'role' => 'student', 'subjects' => null]
            );

            $student = Student::updateOrCreate(
                ['student_code' => $code],
                ['user_id' => $user->id, 'class' => $class, 'department' => 'School']
            );

            foreach ($records as [$subject, $marks, $attendance, $quiz, $assignment]) {
                Performance::firstOrCreate(
                    ['student_id' => $student->id, 'subject' => $subject, 'term' => 'Baseline'],
                    compact('marks', 'attendance') + ['quiz_score' => $quiz, 'assignment_score' => $assignment]
                );
            }

            $student->updateCategory();

            LearningTask::firstOrCreate(
                ['student_id' => $student->id, 'title' => 'Complete adaptive practice set'],
                ['teacher_id' => $teacher->id, 'subject' => 'Mathematics', 'description' => 'Finish the personalized practice set and review mistakes.', 'due_date' => now()->addDays(3), 'progress' => 35]
            );

            AppNotification::firstOrCreate(
                ['user_id' => $user->id, 'title' => 'Weekly learning check'],
                ['message' => 'Your dashboard has new performance insights and recommended tasks.', 'type' => 'info']
            );
        }

        Assignment::firstOrCreate(
            ['title' => 'Foundations Revision Pack', 'subject' => 'Mathematics'],
            ['teacher_id' => $teacher->id, 'description' => 'Revise algebra, ratios, and equation solving.', 'resource_url' => 'https://www.khanacademy.org/math', 'due_date' => now()->addWeek()]
        );

        foreach (Student::where('category', 'Slow Learner')->get() as $student) {
            RemedialPlan::firstOrCreate(
                ['student_id' => $student->id, 'subject' => 'Mathematics'],
                ['weaknesses' => 'Low marks or weak quiz performance detected.', 'recommendations' => 'Daily concept recap, peer practice, visual notes, and short formative quizzes.', 'resources' => 'https://www.khanacademy.org/math', 'status' => 'In Progress']
            );
        }

        SystemActivity::firstOrCreate(
            ['action' => 'Demo data seeded'],
            ['user_id' => $admin->id, 'description' => 'Smart Learning Support System demo dataset is ready.']
        );
    }
}
