<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SmartLearnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        \App\Models\User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@smartlearn.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Teacher
        \App\Models\User::create([
            'name' => 'Dr. Smith',
            'username' => 'teacher',
            'email' => 'teacher@smartlearn.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'subjects' => ['Mathematics', 'Science', 'English'],
        ]);

        // Students
        $studentsData = [
            ['name' => 'John Doe', 'email' => 'john@test.com', 'code' => 'STU001', 'marks' => 30, 'att' => 60], // Slow
            ['name' => 'Jane Smith', 'email' => 'jane@test.com', 'code' => 'STU002', 'marks' => 85, 'att' => 95], // Advanced
            ['name' => 'Mike Ross', 'email' => 'mike@test.com', 'code' => 'STU003', 'marks' => 55, 'att' => 80], // Average
            ['name' => 'Sarah Connor', 'email' => 'sarah@test.com', 'code' => 'STU004', 'marks' => 35, 'att' => 70], // Slow
            ['name' => 'Peter Parker', 'email' => 'peter@test.com', 'code' => 'STU005', 'marks' => 90, 'att' => 98], // Advanced
        ];

        foreach ($studentsData as $data) {
            $user = \App\Models\User::create([
                'name' => $data['name'],
                'username' => strtolower($data['code']),
                'email' => $data['email'],
                'password' => bcrypt('password'),
                'role' => 'student',
            ]);

            $student = \App\Models\Student::create([
                'user_id' => $user->id,
                'student_code' => $data['code'],
                'class' => 'Class 10',
            ]);

            // Add Performance
            \App\Models\Performance::create([
                'student_id' => $student->id,
                'subject' => 'Mathematics',
                'marks' => $data['marks'],
                'attendance' => $data['att'],
                'quiz_score' => $data['marks'] + rand(-5, 5),
                'assignment_score' => $data['marks'] + rand(-5, 5),
            ]);

            $student->updateCategory();

            // If Slow, add a remedial plan
            if ($student->category === 'Slow') {
                \App\Models\RemedialPlan::create([
                    'student_id' => $student->id,
                    'subject' => 'Mathematics',
                    'weaknesses' => 'Struggles with basic algebra and attendance issues.',
                    'recommendations' => 'Visual learning, Extra practice tests, Video tutorials.',
                    'resources' => 'https://youtube.com/math-basics',
                    'status' => 'In Progress',
                ]);
            }
        }
    }
}
