<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SystemActivity;
use App\Models\User;
use App\Support\SchoolCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $users = User::query()
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => ['required', Rule::in(['teacher'])],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => ['required', Rule::in(SchoolCatalog::subjects())],
            'password' => 'nullable|string|min:6',
        ]);

        $plainPassword = $data['password'] ?: 'Teacher@123';
        $data['username'] = $this->uniqueUsername($data['name'], $data['role']);
        $data['password'] = Hash::make($plainPassword);
        $user = User::create($data);

        return back()
            ->with('success', ucfirst($user->role).' account created. Share the login details securely.')
            ->with('staff_credentials', [
                'name' => $user->name,
                'role' => $user->role,
                'username' => $user->username,
                'email' => $user->email,
                'password' => $plainPassword,
                'subjects' => $user->subjects,
            ]);
    }

    public function destroyUser(User $user)
    {
        abort_if($user->id === request()->user()->id, 422, 'You cannot delete yourself.');

        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    public function report()
    {
        $students = Student::with('user')->orderBy('category')->get();
        $lines = ['Name,Username,Email,Student Code,Class,Category,Attendance,Marks,Quiz,Assignment'];

        foreach ($students as $student) {
            $lines[] = implode(',', [
                $student->user->name,
                $student->user->username,
                $student->user->email,
                $student->student_code,
                $student->class,
                $student->category,
                $student->avg_attendance,
                $student->avg_marks,
                $student->avg_quiz,
                $student->assignment_completion,
            ]);
        }

        SystemActivity::create([
            'user_id' => request()->user()->id,
            'action' => 'Report downloaded',
            'description' => 'Student performance CSV was downloaded.',
        ]);

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="smart-learning-report.csv"',
        ]);
    }

    private function uniqueUsername(string $name, string $role): string
    {
        $base = Str::lower($role.'.'.Str::slug($name, '.'));
        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base.'.'.$suffix;
            $suffix++;
        }

        return $username;
    }
}
