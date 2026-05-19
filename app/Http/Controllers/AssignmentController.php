<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Support\SchoolCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => ['required', Rule::in(SchoolCatalog::subjectsFor($request->user()))],
            'description' => 'nullable|string',
            'resource_url' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
        ]);

        $data['teacher_id'] = $request->user()->id;
        Assignment::create($data);

        return back()->with('success', 'Assignment uploaded.');
    }
}
