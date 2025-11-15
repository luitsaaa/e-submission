<?php
// app/Http/Controllers/Student/DashboardController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $student_id = auth()->id();

        $stats = [
            'total_assignments' => Assignment::where('is_active', true)->count(),
            'submitted' => Submission::where('student_id', $student_id)->count(),
            'graded' => Submission::where('student_id', $student_id)->where('status', 'graded')->count(),
            'pending' => Submission::where('student_id', $student_id)->where('status', 'pending')->count(),
        ];

        // Tugas yang belum dikumpulkan
        $available_assignments = Assignment::where('is_active', true)
            ->where('deadline', '>', now())
            ->whereDoesntHave('submissions', function($q) use ($student_id) {
                $q->where('student_id', $student_id);
            })
            ->with('subject')
            ->latest()
            ->take(5)
            ->get();

        // Submission terbaru
        $recent_submissions = Submission::where('student_id', $student_id)
            ->with('assignment.subject')
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact('stats', 'available_assignments', 'recent_submissions'));
    }
}