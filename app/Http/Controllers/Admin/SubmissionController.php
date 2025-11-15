<?php
// app/Http/Controllers/Admin/SubmissionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Submission::with(['student', 'assignment.subject'])
            ->orderBy('submitted_at', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('npm', 'like', "%{$search}%");
            })->orWhereHas('assignment', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $submissions = $query->paginate(10);

        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(Submission $submission)
    {
        $submission->load(['student', 'assignment.subject', 'comments.user']);
        return view('admin.submissions.show', compact('submission'));
    }

    public function grade(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:' . $submission->assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'],
            'status' => 'graded',
        ]);

        return redirect()->back()->with('success', 'Nilai berhasil diberikan!');
    }

    public function download(Submission $submission)
    {
        if (!Storage::disk('public')->exists($submission->file_path)) {
            return redirect()->back()->withErrors(['File tidak ditemukan di server.']);
        }

        return Storage::disk('public')->download($submission->file_path, $submission->file_name);
    }


    public function copyFile(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'destination_folder' => 'required|string',
        ]);

        $originalPath = $submission->file_path;
        $newPath = 'submissions/' . $validated['destination_folder'] . '/' . basename($originalPath);

        Storage::copy($originalPath, $newPath);

        return redirect()->back()->with('success', 'File berhasil dicopy ke folder ' . $validated['destination_folder']);
    }

    public function moveFile(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'destination_folder' => 'required|string',
        ]);

        $originalPath = $submission->file_path;
        $newPath = 'submissions/' . $validated['destination_folder'] . '/' . basename($originalPath);

        Storage::move($originalPath, $newPath);
        $submission->update(['file_path' => $newPath]);

        return redirect()->back()->with('success', 'File berhasil dipindahkan ke folder ' . $validated['destination_folder']);
    }
}