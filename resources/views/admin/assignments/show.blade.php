<!-- ========================================== -->
<!-- resources/views/admin/assignments/show.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Detail Tugas</h5>
                <div>
                    <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="d-inline" 
                          onsubmit="return confirm('Yakin hapus tugas ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-info mb-2">{{ $assignment->subject->code }}</span>
                    <h3>{{ $assignment->title }}</h3>
                    <small class="text-muted">{{ $assignment->subject->name }}</small>
                </div>

                <div class="alert alert-info">
                    <div class="row">
                        <div class="col-md-6">
                            <i class="far fa-clock me-2"></i>
                            <strong>Deadline:</strong> {{ $assignment->deadline->format('d M Y, H:i') }}
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-star me-2"></i>
                            <strong>Nilai Maksimal:</strong> {{ $assignment->max_score }}
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">Deskripsi Tugas:</h6>
                    <p style="white-space: pre-line;">{{ $assignment->description }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">Status:</h6>
                    @if($assignment->is_active)
                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                    @else
                        <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i>Nonaktif</span>
                    @endif
                    
                    @if($assignment->isOverdue())
                        <span class="badge bg-danger ms-2"><i class="fas fa-exclamation-triangle me-1"></i>Melewati Deadline</span>
                    @else
                        <span class="badge bg-info ms-2"><i class="far fa-clock me-1"></i>{{ $assignment->daysUntilDeadline() }} hari lagi</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik Pengumpulan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Total Pengumpulan</small>
                    <h3 class="mb-0 text-primary">{{ $assignment->submissionCount() }}</h3>
                </div>
                <div class="mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block">Sudah Dinilai</small>
                    <h3 class="mb-0 text-success">{{ $assignment->gradedCount() }}</h3>
                </div>
                <div>
                    <small class="text-muted d-block">Belum Dinilai</small>
                    <h3 class="mb-0 text-warning">{{ $assignment->submissionCount() - $assignment->gradedCount() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Pengumpulan -->
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-file-upload me-2"></i>Daftar Pengumpulan</h5>
    </div>
    <div class="card-body">
        @if($assignment->submissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>NPM</th>
                            <th>Dikumpulkan</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignment->submissions as $index => $submission)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $submission->student->name }}</td>
                                <td><span class="badge bg-info">{{ $submission->student->npm }}</span></td>
                                <td>
                                    <div>{{ $submission->submitted_at->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $submission->submitted_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($submission->status === 'graded')
                                        <span class="badge bg-success">Dinilai</span>
                                    @elseif($submission->status === 'late')
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($submission->score !== null)
                                        <span class="badge bg-primary">{{ $submission->score }}/{{ $assignment->max_score }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.submissions.show', $submission) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>Belum ada mahasiswa yang mengumpulkan tugas ini</p>
            </div>
        @endif
    </div>
</div>
@endsection