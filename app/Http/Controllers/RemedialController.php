<?php

namespace App\Http\Controllers;

use App\Models\RemedialPlan;
use App\Models\Student;
use Illuminate\Http\Request;

class RemedialController extends Controller
{
    public function index()
    {
        $plans = RemedialPlan::with('student.user')->get();
        return view('remedial.index', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject' => 'required|string|max:255',
            'weaknesses' => 'nullable|string',
            'recommendations' => 'required|string',
            'resources' => 'nullable|string',
            'status' => 'required|string',
        ]);

        RemedialPlan::create($data);

        return back()->with('success', 'Remedial note uploaded.');
    }

    public function update(Request $request, RemedialPlan $remedial)
    {
        $data = $request->validate([
            'status' => 'required|string',
        ]);

        $remedial->update($data);

        return back()->with('success', 'Remedial status updated.');
    }
}
