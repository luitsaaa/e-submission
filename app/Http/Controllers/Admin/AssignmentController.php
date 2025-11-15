<?php
// app/Http/Controllers/Admin/AssignmentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with('subject')->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('subject_id') && $request->subject_id) {
            $query->where('subject_id', $request->subject_id);
        }

        $assignments = $query->paginate(10);
        $subjects = Subject::all();

        return view('admin.assignments.index', compact('assignments', 'subjects'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('admin.assignments.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:now',
            'max_score' => 'required|integer|min:1|max:100',
        ]);

        Assignment::create($validated);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['subject', 'submissions.student']);
        return view('admin.assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        $subjects = Subject::all();
        return view('admin.assignments.edit', compact('assignment', 'subjects'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'max_score' => 'required|integer|min:1|max:100',
            'is_active' => 'boolean',
        ]);

        $assignment->update($validated);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Tugas berhasil diupdate!');
    }

    public function destroy(Assignment $assignment)
    {
        // Hapus semua file submissions terkait
        foreach ($assignment->submissions as $submission) {
            $submission->deleteFile();
        }

        $assignment->delete();

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
