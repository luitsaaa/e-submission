<!-- resources/views/profile/index.blade.php -->
@extends('layouts.app')

@section('title', 'Profile Saya')
@section('subtitle', 'Kelola informasi profil Anda')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle" style="font-size: 80px; color: var(--primary);"></i>
                </div>
                <h5>{{ auth()->user()->name }}</h5>
                <p class="text-muted">{{ auth()->user()->isAdmin() ? 'Dosen' : 'Mahasiswa' }}</p>
                @if(auth()->user()->npm)
                    <span class="badge bg-primary">NPM: {{ auth()->user()->npm }}</span>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi Akun</h6>
                <div class="mb-2">
                    <small class="text-muted d-block">Email</small>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>
                @if(auth()->user()->phone)
                <div class="mb-2">
                    <small class="text-muted d-block">Telepon</small>
                    <strong>{{ auth()->user()->phone }}</strong>
                </div>
                @endif
                <div>
                    <small class="text-muted d-block">Terdaftar</small>
                    <strong>{{ auth()->user()->created_at->format('d M Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Profile</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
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

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-user me-2"></i>Nama Lengkap
                        </label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-envelope me-2"></i>Email
                        </label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @if(auth()->user()->isStudent())
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-id-card me-2"></i>NPM
                            </label>
                            <input type="text" name="npm" class="form-control @error('npm') is-invalid @enderror" 
                                   value="{{ old('npm', auth()->user()->npm) }}">
                            @error('npm')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-phone me-2"></i>No. Telepon
                        </label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone', auth()->user()->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i>Keamanan</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Ganti password secara berkala untuk menjaga keamanan akun Anda
                </p>
                <a href="{{ route('profile.change-password') }}" class="btn btn-warning">
                    <i class="fas fa-lock me-2"></i>Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>
@endsection