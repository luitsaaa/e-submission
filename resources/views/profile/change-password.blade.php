<!-- ========================================== -->
<!-- resources/views/profile/change-password.blade.php -->
<!-- ========================================== -->

@extends('layouts.app')

@section('title', 'Ganti Password')
@section('subtitle', 'Ubah password akun Anda')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Ganti Password</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tips Keamanan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Gunakan minimal 8 karakter</li>
                        <li>Kombinasikan huruf besar, kecil, dan angka</li>
                        <li>Jangan gunakan password yang mudah ditebak</li>
                    </ul>
                </div>

                <form action="{{ route('profile.change-password.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-lock me-2"></i>Password Lama
                        </label>
                        <input type="password" name="current_password" 
                               class="form-control @error('current_password') is-invalid @enderror" 
                               required placeholder="Masukkan password lama">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key me-2"></i>Password Baru
                        </label>
                        <input type="password" name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               required placeholder="Masukkan password baru (min. 8 karakter)">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-check-circle me-2"></i>Konfirmasi Password Baru
                        </label>
                        <input type="password" name="password_confirmation" 
                               class="form-control" 
                               required placeholder="Ulangi password baru">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Password
                        </button>
                        <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection