<?php
// app/Http/Controllers/Student/SubmissionController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Submission::with('assignment.subject')
            ->where('student_id', auth()->id())
            ->orderBy('submitted_at', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('assignment', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $submissions = $query->paginate(10);

        return view('student.submissions.index', compact('submissions'));
    }

    public function create(Assignment $assignment)
    {
        // Check if already submitted
        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existing) {
            return redirect()->route('student.assignments.show', $assignment)
                ->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        return view('student.submissions.create', compact('assignment'));
    }

    public function store(Request $request, Assignment $assignment)
    {
        // Check if already submitted
        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existing) {
            return redirect()->route('student.assignments.show', $assignment)
                ->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240', // Max 10MB
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs(
            'submissions/' . $assignment->id . '/' . auth()->id(),
            $fileName,
            'public'
        );

        $status = now()->isAfter($assignment->deadline) ? 'late' : 'pending';

        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => auth()->id(),
            'file_path' => $filePath,
            'file_name' => $file->getClientOriginalName(),
            'submitted_at' => now(),
            'status' => $status,
        ]);

        return redirect()->route('student.assignments.show', $assignment)
            ->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function show(Submission $submission)
    {
        // Check authorization
        if ($submission->student_id !== auth()->id()) {
            abort(403);
        }

        $submission->load(['assignment.subject', 'comments.user']);

        return view('student.submissions.show', compact('submission'));
    }

    public function download(Submission $submission)
    {
        // Check authorization
        if ($submission->student_id !== auth()->id()) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($submission->file_path)) {
            return redirect()->back()->withErrors(['File tidak ditemukan di server.']);
        }

        return Storage::disk('public')->download($submission->file_path, $submission->file_name);
    }
}
