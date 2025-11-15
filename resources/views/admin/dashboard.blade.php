<!-- ========================================== -->
<!-- resources/views/admin/dashboard.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--info);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Total Mata Kuliah</h6>
                        <h2 class="mb-0">{{ $stats['total_subjects'] }}</h2>
                    </div>
                    <div class="fs-1 text-info"><i class="fas fa-book"></i></div>
                </div>
            </div>
        </div>
    </div>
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
        <div class="card stat-card" style="border-left-color: var(--warning);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Belum Dinilai</h6>
                        <h2 class="mb-0">{{ $stats['pending_submissions'] }}</h2>
                    </div>
                    <div class="fs-1 text-warning"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: var(--success);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-2">Total Mahasiswa</h6>
                        <h2 class="mb-0">{{ $stats['total_students'] }}</h2>
                    </div>
                    <div class="fs-1 text-success"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-file-upload me-2"></i>Pengumpulan Terbaru</h5>
            </div>
            <div class="card-body">
                @forelse($recent_submissions as $submission)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1">{{ $submission->assignment->title }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>{{ $submission->student->name }}
                                <span class="mx-2">•</span>
                                <i class="far fa-clock me-1"></i>{{ $submission->submitted_at->diffForHumans() }}
                            </small>
                        </div>
                        <span class="badge badge-status bg-{{ $submission->status === 'graded' ? 'success' : 'warning' }}">
                            {{ ucfirst($submission->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada pengumpulan</p>
                @endforelse
                <a href="{{ route('admin.submissions.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Deadline Mendekati</h5>
            </div>
            <div class="card-body">
                @forelse($upcoming_deadlines as $assignment)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1">{{ $assignment->title }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-book me-1"></i>{{ $assignment->subject->name }}
                            </small>
                        </div>
                        <div class="text-end">
                            <div class="text-danger fw-bold">{{ $assignment->deadline->format('d M Y') }}</div>
                            <small class="text-muted">{{ $assignment->daysUntilDeadline() }} hari lagi</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada deadline mendekati</p>
                @endforelse
                <a href="{{ route('admin.assignments.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection