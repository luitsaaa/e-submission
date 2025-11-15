<!-- ========================================== -->
<!-- resources/views/student/assignments/show.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Detail Tugas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-info mb-2">{{ $assignment->subject->code }} - {{ $assignment->subject->name }}</span>
                    <h3>{{ $assignment->title }}</h3>
                </div>

                <div class="alert alert-info">
                    <i class="far fa-clock me-2"></i>
                    <strong>Deadline:</strong> {{ $assignment->deadline->format('d M Y, H:i') }}
                    @if(!$assignment->isOverdue())
                        ({{ $assignment->daysUntilDeadline() }} hari lagi)
                    @else
                        <span class="text-danger">(Terlewat)</span>
                    @endif
                </div>

                <div class="mb-3">
                    <h6>Deskripsi:</h6>
                    <p style="white-space: pre-line;">{{ $assignment->description }}</p>
                </div>

                <div class="mb-3">
                    <h6>Nilai Maksimal:</h6>
                    <span class="badge bg-primary fs-6">{{ $assignment->max_score }} poin</span>
                </div>

                @if($submission)
                    <div class="alert alert-success">
                        <h6><i class="fas fa-check-circle me-2"></i>Status Pengumpulan</h6>
                        <p class="mb-0">
                            Anda telah mengumpulkan tugas ini pada {{ $submission->submitted_at->format('d M Y, H:i') }}
                        </p>
                        @if($submission->status === 'graded')
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Nilai: <strong>{{ $submission->score }}/{{ $assignment->max_score }}</strong></span>
                                <a href="{{ route('student.submissions.show', $submission) }}" class="btn btn-sm btn-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <a href="{{ route('student.submissions.create', $assignment) }}" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-upload me-2"></i>Kumpulkan Tugas Sekarang
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Pengumpulan</small>
                    <h4>{{ $assignment->submissionCount() }}</h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Sudah Dinilai</small>
                    <h4>{{ $assignment->gradedCount() }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
