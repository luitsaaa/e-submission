<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_subjects' => Subject::count(),
            'total_assignments' => Assignment::count(),
            'total_submissions' => Submission::count(),
            'total_students' => User::where('role', 'student')->count(),
            'pending_submissions' => Submission::where('status', 'pending')->count(),
        ];

        $recent_submissions = Submission::with(['student', 'assignment.subject'])
            ->latest()
            ->take(5)
            ->get();

        $upcoming_deadlines = Assignment::where('deadline', '>', now())
            ->orderBy('deadline')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_submissions', 'upcoming_deadlines'));
    }
}
