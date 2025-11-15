<!-- ========================================== -->
<!-- resources/views/admin/submissions/show.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Detail Pengumpulan')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Detail Pengumpulan Tugas</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Mahasiswa:</strong>
                        <div>{{ $submission->student->name }}</div>
                        <small class="text-muted">NPM: {{ $submission->student->npm }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Tugas:</strong>
                        <div>{{ $submission->assignment->title }}</div>
                        <small class="text-muted">{{ $submission->assignment->subject->name }}</small>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <strong>Waktu Pengumpulan:</strong>
                    <div>{{ $submission->submitted_at->format('d M Y, H:i') }}</div>
                    @if($submission->isLate())
                        <span class="badge bg-danger">Terlambat</span>
                    @else
                        <span class="badge bg-success">Tepat Waktu</span>
                    @endif
                </div>

                <div class="mb-3">
                    <strong>File yang Dikumpulkan:</strong>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-file-pdf text-danger fs-3"></i>
                        <div>
                            <div>{{ $submission->file_name }}</div>
                            <small class="text-muted">{{ $submission->getFormattedFileSize() }}</small>
                        </div>
                        <a href="{{ route('admin.submissions.download', $submission) }}" class="btn btn-sm btn-primary ms-auto">
                            <i class="fas fa-download me-1"></i> Download
                        </a>
                    </div>
                </div>

                <hr>

                <h6>Beri Nilai & Feedback</h6>
                <form action="{{ route('admin.submissions.grade', $submission) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nilai (Maks: {{ $submission->assignment->max_score }})</label>
                        <input type="number" name="score" class="form-control @error('score') is-invalid @enderror" 
                               value="{{ old('score', $submission->score) }}" 
                               min="0" max="{{ $submission->assignment->max_score }}" required>
                        @error('score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Feedback</label>
                        <textarea name="feedback" class="form-control @error('feedback') is-invalid @enderror" 
                                  rows="4">{{ old('feedback', $submission->feedback) }}</textarea>
                        @error('feedback')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Nilai
                    </button>
                </form>

                <hr>

                <h6>File Management</h6>
                <div class="row g-2">
                    <div class="col-md-6">
                        <form action="{{ route('admin.submissions.copy', $submission) }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="destination_folder" class="form-control" placeholder="semester_1" required>
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('admin.submissions.move', $submission) }}" method="POST" onsubmit="return confirm('Yakin ingin memindahkan file?')">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="destination_folder" class="form-control" placeholder="semester_1" required>
                                <button class="btn btn-outline-warning" type="submit">
                                    <i class="fas fa-arrows-alt"></i> Move
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-comment me-2"></i>Komentar</h6>
            </div>
            <div class="card-body">
                @forelse($submission->comments as $comment)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $comment->user->name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0 mt-1">{{ $comment->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada komentar</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection