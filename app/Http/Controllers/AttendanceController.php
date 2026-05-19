<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use App\Support\SchoolCatalog;

class AttendanceController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->latest()->get();
        return view('attendance.index', [
            'students' => $students,
            'classes' => SchoolCatalog::classes(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($data['attendance'] as $studentId => $attendance) {
            $student = Student::find($studentId);

            if ($student) {
                $student->avg_attendance = $attendance;
                $student->updateCategory();
            }
        }

        return back()->with('success', 'Attendance updated.');
    }
}
