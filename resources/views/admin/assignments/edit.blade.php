<!-- resources/views/admin/assignments/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Tugas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.assignments.update', $assignment) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Mata Kuliah</label>
                <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                    <option value="">Pilih Mata Kuliah</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id', $assignment->subject_id) == $subject->id ? 'selected' : '' }}>
                            {{ $subject->code }} - {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Tugas</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                       value="{{ old('title', $assignment->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                          rows="5" required>{{ old('description', $assignment->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="datetime-local" name="deadline" class="form-control @error('deadline') is-invalid @enderror" 
                           value="{{ old('deadline', $assignment->deadline->format('Y-m-d\TH:i')) }}" required>
                    @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nilai Maksimal</label>
                    <input type="number" name="max_score" class="form-control @error('max_score') is-invalid @enderror" 
                           value="{{ old('max_score', $assignment->max_score) }}" min="1" max="100" required>
                    @error('max_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                       {{ old('is_active', $assignment->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">
                    Tugas Aktif
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Tugas
                </button>
                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection