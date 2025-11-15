<!-- resources/views/student/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--primary);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Total Tugas</h6>
                        <h2 class="mb-0">{{ $stats['total_assignments'] }}</h2>
                    </div>
                    <div class="fs-1 text-primary"><i class="fas fa-tasks"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--success);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Sudah Dikumpulkan</h6>
                        <h2 class="mb-0">{{ $stats['submitted'] }}</h2>
                    </div>
                    <div class="fs-1 text-success"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--info);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Sudah Dinilai</h6>
                        <h2 class="mb-0">{{ $stats['graded'] }}</h2>
                    </div>
                    <div class="fs-1 text-info"><i class="fas fa-star"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--warning);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Menunggu Nilai</h6>
                        <h2 class="mb-0">{{ $stats['pending'] }}</h2>
                    </div>
                    <div class="fs-1 text-warning"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Tugas Tersedia</h5>
            </div>
            <div class="card-body">
                @forelse($available_assignments as $assignment)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $assignment->title }}</h6>
                                <small class="text-muted">
                                    <i class="fas fa-book me-1"></i>{{ $assignment->subject->name }}
                                </small>
                            </div>
                            <a href="{{ route('student.assignments.show', $assignment) }}" class="btn btn-sm btn-primary">
                                Lihat
                            </a>
                        </div>
                        <div class="mt-2">
                            <small class="text-danger">
                                <i class="far fa-clock me-1"></i>Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}
                                ({{ $assignment->daysUntilDeadline() }} hari lagi)
                            </small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada tugas tersedia saat ini</p>
                @endforelse
                <a href="{{ route('student.assignments.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Pengumpulan Terbaru</h5>
            </div>
            <div class="card-body">
                @forelse($recent_submissions as $submission)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1">{{ $submission->assignment->title }}</h6>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>{{ $submission->submitted_at->diffForHumans() }}
                            </small>
                        </div>
                        <div>
                            @if($submission->status === 'graded')
                                <span class="badge bg-success">{{ $submission->score }}/{{ $submission->assignment->max_score }}</span>
                            @else
                                <span class="badge bg-warning">{{ ucfirst($submission->status) }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada pengumpulan</p>
                @endforelse
                <a href="{{ route('student.submissions.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection