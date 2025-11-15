<!-- resources/views/admin/subjects/index.blade.php -->
@extends('layouts.app')

@section('title', 'Kelola Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-book me-2"></i>Daftar Mata Kuliah</h5>
        <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Mata Kuliah
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode mata kuliah..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Deskripsi</th>
                        <th>Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subject)
                        <tr>
                            <td><span class="badge bg-primary">{{ $subject->code }}</span></td>
                            <td class="fw-bold">{{ $subject->name }}</td>
                            <td>{{ Str::limit($subject->description, 50) }}</td>
                            <td><i class="fas fa-user me-1"></i>{{ $subject->teacher->name }}</td>
                            <td>
                                <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus mata kuliah ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $subjects->links() }}</div>
    </div>
</div>
@endsection