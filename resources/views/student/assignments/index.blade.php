<!-- ========================================== -->
<!-- resources/views/student/assignments/index.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Tugas Tersedia')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Daftar Tugas</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari tugas..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <div class="row g-3">
            @forelse($assignments as $assignment)
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-info">{{ $assignment->subject->code }}</span>
                                @if($assignment->isOverdue())
                                    <span class="badge bg-danger">Terlewat</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </div>
                            <h5 class="card-title">{{ $assignment->title }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($assignment->description, 100) }}</p>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}
                                </small>
                            </div>

                            @if($assignment->user_submission)
                                <div class="alert alert-success mb-2">
                                    <i class="fas fa-check-circle me-2"></i>Sudah Dikumpulkan
                                    @if($assignment->user_submission->status === 'graded')
                                        <div class="mt-1">Nilai: {{ $assignment->user_submission->score }}/{{ $assignment->max_score }}</div>
                                    @endif
                                </div>
                            @else
                                <a href="{{ route('student.assignments.show', $assignment) }}" class="btn btn-primary w-100">
                                    <i class="fas fa-upload me-2"></i>Kumpulkan Tugas
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted text-center">Tidak ada tugas tersedia</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $assignments->links() }}</div>
    </div>
</div>
@endsection