<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Student;
use App\Models\SystemActivity;
use App\Models\User;
use App\Support\SchoolCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user')
            ->when(request('search'), function ($query, $search) {
                $query->where('student_code', 'like', "%{$search}%")
                    ->orWhere('class', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(12);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create', [
            'classes' => SchoolCatalog::classes(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'student_code' => 'nullable|string|unique:students',
            'class' => ['required', Rule::in(SchoolCatalog::classes())],
            'phone' => 'nullable|string|max:30',
        ]);

        $studentCode = $request->filled('student_code')
            ? Str::upper(Str::slug($request->student_code, ''))
            : $this->nextStudentCode();
        $username = $this->uniqueUsername($studentCode);
        $temporaryPassword = $this->temporaryPassword();
        $email = $request->filled('email')
            ? Str::lower($request->email)
            : "{$username}@students.smartlearn.local";

        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($temporaryPassword),
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'student_code' => $studentCode,
            'class' => $request->class,
            'department' => 'School',
            'phone' => $request->phone,
        ]);

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to Smart Learning',
            'message' => "Your student dashboard is ready. Username: {$username}. Temporary password: {$temporaryPassword}",
            'type' => 'success',
        ]);

        SystemActivity::create([
            'user_id' => $request->user()->id,
            'action' => 'Student enrolled',
            'description' => "{$student->student_code} was added to {$student->class}.",
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student enrolled successfully. Share the generated login details with the student.')
            ->with('student_credentials', [
                'name' => $user->name,
                'username' => $username,
                'email' => $email,
                'password' => $temporaryPassword,
            ]);
    }

    public function show(Student $student)
    {
        $student->load(['user', 'performances', 'remedialPlans', 'tasks']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        return view('students.edit', [
            'student' => $student,
            'classes' => SchoolCatalog::classes(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['nullable', 'email', Rule::unique('users')->ignore($student->user_id)],
            'student_code' => ['required', Rule::unique('students')->ignore($student)],
            'class' => ['required', Rule::in(SchoolCatalog::classes())],
            'phone' => 'nullable|string|max:30',
        ]);

        $student->user->update([
            'name' => $request->name,
            'email' => $request->filled('email') ? Str::lower($request->email) : $student->user->email,
        ]);
        $student->update($request->only('student_code', 'class', 'phone'));

        return redirect()->route('students.show', $student)->with('success', 'Student profile updated.');
    }

    public function destroy(Student $student)
    {
        $student->user()->delete();

        return redirect()->route('students.index')->with('success', 'Student removed.');
    }

    private function nextStudentCode(): string
    {
        $next = (Student::max('id') ?? 0) + 1;

        do {
            $code = 'STU'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Student::where('student_code', $code)->exists());

        return $code;
    }

    private function uniqueUsername(string $studentCode): string
    {
        $base = Str::lower(Str::slug($studentCode, ''));
        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base.$suffix;
            $suffix++;
        }

        return $username;
    }

    private function temporaryPassword(): string
    {
        return Str::upper(Str::random(4)).random_int(1000, 9999).'!';
    }
}
