<!-- ========================================== -->
<!-- resources/views/student/submissions/create.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Kumpulkan Tugas')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Form Pengumpulan Tugas</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <h6><i class="fas fa-info-circle me-2"></i>{{ $assignment->title }}</h6>
            <p class="mb-0">Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}</p>
        </div>

        <form action="{{ route('student.submissions.store', $assignment) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label fw-bold">Upload File Tugas</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required accept=".pdf,.doc,.docx,.zip,.rar">
                <small class="text-muted">Format: PDF, DOC, DOCX, ZIP, RAR (Maks. 10MB)</small>
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Perhatian:</strong> Pastikan file yang Anda upload sudah benar. Setelah dikumpulkan, Anda tidak bisa mengubahnya.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane me-2"></i>Kumpulkan Tugas
                </button>
                <a href="{{ route('student.assignments.show', $assignment) }}" class="btn btn-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection