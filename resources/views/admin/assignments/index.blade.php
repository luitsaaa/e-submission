<!-- ========================================== -->
<!-- resources/views/admin/assignments/index.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Kelola Tugas')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Daftar Tugas</h5>
        <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Tugas
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari tugas..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="subject_id" class="form-select">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit"><i class="fas fa-search"></i> Cari</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Judul Tugas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Pengumpulan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                        <tr>
                            <td><span class="badge bg-info">{{ $assignment->subject->code }}</span></td>
                            <td class="fw-bold">{{ $assignment->title }}</td>
                            <td>
                                <div>{{ $assignment->deadline->format('d M Y, H:i') }}</div>
                                <small class="text-muted">
                                    @if($assignment->isOverdue())
                                        <span class="text-danger">Terlewat</span>
                                    @else
                                        <span class="text-success">{{ $assignment->daysUntilDeadline() }} hari lagi</span>
                                    @endif
                                </small>
                            </td>
                            <td>
                                @if($assignment->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $assignment->gradedCount() }}/{{ $assignment->submissionCount() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.assignments.show', $assignment) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus tugas ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $assignments->links() }}</div>
    </div>
</div>
@endsection