<?php
// app/Http/Controllers/Student/AssignmentController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with('subject')
            ->where('is_active', true)
            ->orderBy('deadline', 'asc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('subject', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $assignments = $query->paginate(10);

        // Check submission status for each assignment
        foreach ($assignments as $assignment) {
            $assignment->user_submission = $assignment->submissions()
                ->where('student_id', auth()->id())
                ->first();
        }

        return view('student.assignments.index', compact('assignments'));
    }

    public function show(Assignment $assignment)
    {
        $assignment->load('subject');
        
        $submission = $assignment->submissions()
            ->where('student_id', auth()->id())
            ->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }
}
