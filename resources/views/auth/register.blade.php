<!-- ========================================== -->
<!-- resources/views/auth/register.blade.php -->
<!-- ONLY FOR STUDENTS - Dosen created manually -->
<!-- ========================================== -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - E-Submission Platform</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-container {
            display: flex;
            max-width: 1200px;
            width: 95%;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .auth-left {
            flex: 1;
            padding: 60px 50px;
            background: white;
            max-height: 90vh;
            overflow-y: auto;
        }
        .auth-right {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .auth-right::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            font-size: 24px;
            font-weight: 700;
            color: #1a202c;
        }
        .logo i {
            color: #667eea;
            font-size: 32px;
        }
        .auth-tabs {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            border-bottom: 2px solid #e2e8f0;
        }
        .auth-tab {
            padding: 10px 0;
            font-size: 18px;
            font-weight: 600;
            color: #a0aec0;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s;
        }
        .auth-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0aec0;
        }
        .btn-primary {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
        }
        .checkbox-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 20px 0;
        }
        .checkbox-wrapper input {
            margin-top: 4px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .checkbox-wrapper label {
            font-size: 14px;
            color: #4a5568;
        }
        .illustration {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        .illustration-text {
            color: white;
            margin-top: 40px;
        }
        .illustration-text h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .illustration-text p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-danger {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        .info-box {
            background: #e6f3ff;
            border-left: 4px solid #667eea;
            padding: 16px;
            margin-bottom: 24px;
            border-radius: 8px;
        }
        .info-box p {
            margin: 0;
            color: #2d3748;
            font-size: 14px;
        }
        .info-box strong {
            color: #667eea;
        }
        @media (max-width: 968px) {
            .auth-container {
                flex-direction: column;
            }
            .auth-right {
                order: -1;
                padding: 40px;
            }
            .auth-left {
                max-height: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Form -->
        <div class="auth-left">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>E-Submission</span>
            </div>

            <div class="auth-tabs">
                <div class="auth-tab" onclick="window.location.href='{{ route('login') }}'">Login</div>
                <div class="auth-tab active">Sign Up</div>
            </div>

            <div class="info-box">
                <p><i class="fas fa-info-circle me-2"></i><strong>Pendaftaran Mahasiswa</strong><br>
                Halaman ini khusus untuk pendaftaran mahasiswa. Untuk akun dosen, hubungi administrator.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Hidden field: role always student -->
                <input type="hidden" name="role" value="student">

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" 
                           placeholder="Masukkan nama lengkap Anda" 
                           value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="nama@email.com" 
                           value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">NPM (Nomor Pokok Mahasiswa)</label>
                    <input type="text" name="npm" class="form-control" 
                           placeholder="Contoh: 2024001" 
                           value="{{ old('npm') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" 
                           placeholder="08xxxxxxxxxx" 
                           value="{{ old('phone') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" class="form-control" 
                               placeholder="Minimal 8 karakter" 
                               id="password" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" class="form-control" 
                               placeholder="Ulangi password Anda" 
                               id="password_confirmation" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('password_confirmation')"></i>
                    </div>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">
                        Saya setuju dengan <a href="#" style="color: #667eea;">Syarat & Ketentuan</a> 
                        yang berlaku
                    </label>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>

                <p style="text-align: center; margin-top: 20px; color: #a0aec0;">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color: #667eea; font-weight: 600;">Login</a>
                </p>
            </form>
        </div>

        <!-- Right Side - Illustration -->
        <div class="auth-right">
            <div class="illustration">
                <div style="font-size: 200px; color: rgba(255,255,255,0.9);">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="illustration-text">
                    <h2>Join Us Today!</h2>
                    <p>Daftar sekarang dan mulai mengelola tugas Anda dengan lebih mudah dan efisien</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>