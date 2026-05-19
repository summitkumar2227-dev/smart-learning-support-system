<?php

namespace App\Http\Controllers;

use App\Models\LearningTask;
use App\Support\SchoolCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LearningTaskController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => ['nullable', Rule::in(SchoolCatalog::subjectsFor($request->user()))],
            'due_date' => 'nullable|date',
        ]);

        $data['teacher_id'] = $request->user()->id;
        LearningTask::create($data);

        return back()->with('success', 'Task assigned.');
    }

    public function update(Request $request, LearningTask $task)
    {
        $data = $request->validate([
            'status' => 'required|string',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $task->update($data);

        return back()->with('success', 'Task progress updated.');
    }
}
