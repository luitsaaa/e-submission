<!-- ========================================== -->
<!-- resources/views/student/submissions/index.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Riwayat Pengumpulan')
@section('subtitle', 'Lihat semua tugas yang sudah dikumpulkan')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pengumpulan Tugas</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari tugas..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="graded" {{ request('status') === 'graded' ? 'selected' : '' }}>Dinilai</option>
                        <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tugas</th>
                        <th>Mata Kuliah</th>
                        <th>Dikumpulkan</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td class="fw-bold">{{ $submission->assignment->title }}</td>
                            <td><small class="text-muted">{{ $submission->assignment->subject->name }}</small></td>
                            <td>{{ $submission->submitted_at->format('d M Y, H:i') }}</td>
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
                                    <span class="badge bg-primary">{{ $submission->score }}/{{ $submission->assignment->max_score }}</span>
                                @else
                                    <span class="text-muted">Belum dinilai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('student.submissions.show', $submission) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada pengumpulan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $submissions->links() }}</div>
    </div>
</div>
@endsection