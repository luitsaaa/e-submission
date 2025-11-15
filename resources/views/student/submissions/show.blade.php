
<!-- ========================================== -->
<!-- resources/views/student/submissions/show.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Detail Pengumpulan')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Detail Pengumpulan Tugas</h5>
            </div>
            <div class="card-body">
                <!-- Assignment Info -->
                <div class="alert alert-info">
                    <h6 class="mb-2">
                        <i class="fas fa-tasks me-2"></i>{{ $submission->assignment->title }}
                    </h6>
                    <small class="text-muted">
                        <i class="fas fa-book me-1"></i>{{ $submission->assignment->subject->name }}
                    </small>
                </div>

                <!-- Submission Status -->
                <div class="card bg-light mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Status Pengumpulan</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Waktu Pengumpulan</small>
                                <strong>{{ $submission->submitted_at->format('d M Y, H:i') }}</strong>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Status</small>
                                @if($submission->status === 'graded')
                                    <span class="badge bg-success">Sudah Dinilai</span>
                                @elseif($submission->status === 'late')
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-warning">Menunggu Penilaian</span>
                                @endif
                            </div>
                        </div>

                        @if($submission->isLate())
                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Pengumpulan Terlambat!</strong><br>
                                Deadline: {{ $submission->assignment->deadline->format('d M Y, H:i') }}
                            </div>
                        @else
                            <div class="alert alert-success mt-3 mb-0">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Tepat Waktu!</strong><br>
                                Dikumpulkan sebelum deadline
                            </div>
                        @endif
                    </div>
                </div>

                <!-- File Info -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">File yang Dikumpulkan</h6>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if(str_ends_with($submission->file_name, '.pdf'))
                                        <i class="fas fa-file-pdf text-danger fa-3x"></i>
                                    @elseif(str_ends_with($submission->file_name, '.doc') || str_ends_with($submission->file_name, '.docx'))
                                        <i class="fas fa-file-word text-primary fa-3x"></i>
                                    @else
                                        <i class="fas fa-file-archive text-warning fa-3x"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $submission->file_name }}</h6>
                                    <small class="text-muted">{{ $submission->getFormattedFileSize() }}</small>
                                </div>
                                <div>
                                    <a href="{{ route('student.submissions.download', $submission) }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grade & Feedback -->
                @if($submission->status === 'graded')
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Penilaian</h6>
                        <div class="card border-success">
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="display-4 text-success fw-bold">
                                        {{ $submission->score }}
                                    </div>
                                    <small class="text-muted">dari {{ $submission->assignment->max_score }}</small>
                                </div>

                                @if($submission->feedback)
                                    <hr>
                                    <h6 class="fw-bold">Feedback dari Dosen:</h6>
                                    <div class="alert alert-light">
                                        <p class="mb-0" style="white-space: pre-line;">{{ $submission->feedback }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Tugas Anda sedang dalam proses penilaian. Harap menunggu feedback dari dosen.
                    </div>
                @endif

                <!-- Comments Section -->
                <div class="mt-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-comments me-2"></i>Komentar
                    </h6>
                    @forelse($submission->comments as $comment)
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>
                                        @if($comment->user->isAdmin())
                                            <i class="fas fa-user-tie me-1 text-primary"></i>
                                        @else
                                            <i class="fas fa-user me-1"></i>
                                        @endif
                                        {{ $comment->user->name }}
                                    </strong>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0">{{ $comment->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">Belum ada komentar</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Assignment Details Card -->
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Info Tugas</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Mata Kuliah</small>
                    <strong>{{ $submission->assignment->subject->name }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Kode</small>
                    <span class="badge bg-info">{{ $submission->assignment->subject->code }}</span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Deadline</small>
                    <strong>{{ $submission->assignment->deadline->format('d M Y, H:i') }}</strong>
                </div>
                <div>
                    <small class="text-muted d-block">Nilai Maksimal</small>
                    <strong>{{ $submission->assignment->max_score }}</strong>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-3">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('student.assignments.show', $submission->assignment) }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="fas fa-eye me-2"></i>Lihat Detail Tugas
                </a>
                <a href="{{ route('student.submissions.download', $submission) }}" class="btn btn-outline-success w-100 mb-2">
                    <i class="fas fa-download me-2"></i>Download File Saya
                </a>
                <a href="{{ route('student.submissions.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat
                </a>
            </div>
        </div>
    </div>
</div>
@endsection