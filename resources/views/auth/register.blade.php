<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Mahasiswa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    
    <style>
        body {
            color: #000;
            overflow-x: hidden;
            height: 100vh;
            background-color: #B0BEC5;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .card-custom {
            box-shadow: 0px 4px 8px 0px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 30px;
            background: white;
            text-align: center;
        }
        .btn-custom {
            background: linear-gradient(135deg, #2A5298, #1E3C72);
            color: white;
            width: 100%;
        }
        .btn-custom:hover {
            background-color: #000;
            color: white;
        }
        .form-control {
            border-radius: 5px;
        }
        .logo {
            width: 100px;
            margin-bottom: 15px;
        }
        .form-label {
            font-weight: bold;
            text-align: left;
            display: block;
        }
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
        }

        /* Tombol Home */
        .btn-home {
            position: absolute;
            top: 10px;
            left: 10px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .btn-home img {
            width: 30px;
            height: auto;
        }

        .btn-home:hover img {
            opacity: 0.7;
        }
    </style>
</head>
<body>

    <!-- Tombol Home -->
    <a href="{{ url('/') }}" class="btn-home">
        <img src="https://cdn-icons-png.flaticon.com/512/25/25694.png" alt="Home Icon">
    </a>

    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-6">
                <div class="card card-custom">
                    <div class="text-center">
                        <img src="{{ asset('assets/images/logo2.png') }}" class="logo" alt="Lambang">
                    </div>
                    <h3 class="text-center fw-bold">Daftar Akun Mahasiswa</h3>
                    <p class="text-center">Isi data berikut untuk membuat akun mahasiswa baru</p>
                    
                    <!-- Info Email -->
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Penting:</strong> Email harus menggunakan Gmail (@gmail.com)
                    </div>
                    
                    <hr>

                    <!-- Form Register -->
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3 text-start">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Email Gmail</label>
                            <input type="email" name="email" class="form-control" placeholder="contoh@gmail.com" required>
                            <small class="text-muted">Harus menggunakan Gmail (@gmail.com)</small>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            <small class="text-muted">Minimal 8 karakter dengan campuran huruf besar, kecil, dan angka</small>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                        <button type="submit" class="btn btn-custom">Daftar Mahasiswa</button>
                    </form>

                    <p class="text-center mt-3">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-danger fw-bold">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password validation
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmPasswordInput = document.querySelector('input[name="password_confirmation"]');
        
        function validatePassword(password) {
            const minLength = password.length >= 8;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumbers = /\d/.test(password);
            
            return {
                isValid: minLength && hasUpperCase && hasLowerCase && hasNumbers,
                minLength,
                hasUpperCase,
                hasLowerCase,
                hasNumbers
            };
        }
        
        function updatePasswordFeedback() {
            const password = passwordInput.value;
            const validation = validatePassword(password);
            
            // Remove existing feedback
            const existingFeedback = passwordInput.parentNode.querySelector('.password-feedback');
            if (existingFeedback) {
                existingFeedback.remove();
            }
            
            if (password.length > 0) {
                const feedback = document.createElement('div');
                feedback.className = 'password-feedback mt-2';
                feedback.innerHTML = `
                    <small class="d-block ${validation.minLength ? 'text-success' : 'text-danger'}">
                        <i class="fas fa-${validation.minLength ? 'check' : 'times'}"></i> Minimal 8 karakter
                    </small>
                    <small class="d-block ${validation.hasUpperCase ? 'text-success' : 'text-danger'}">
                        <i class="fas fa-${validation.hasUpperCase ? 'check' : 'times'}"></i> Huruf besar (A-Z)
                    </small>
                    <small class="d-block ${validation.hasLowerCase ? 'text-success' : 'text-danger'}">
                        <i class="fas fa-${validation.hasLowerCase ? 'check' : 'times'}"></i> Huruf kecil (a-z)
                    </small>
                    <small class="d-block ${validation.hasNumbers ? 'text-success' : 'text-danger'}">
                        <i class="fas fa-${validation.hasNumbers ? 'check' : 'times'}"></i> Angka (0-9)
                    </small>
                `;
                passwordInput.parentNode.appendChild(feedback);
            }
        }
        
        passwordInput.addEventListener('input', updatePasswordFeedback);
        
        // Email validation
        const emailInput = document.querySelector('input[name="email"]');
        emailInput.addEventListener('input', function() {
            const email = this.value;
            const isGmail = email.endsWith('@gmail.com');
            
            if (email.length > 0 && !isGmail) {
                this.setCustomValidity('Email harus menggunakan Gmail (@gmail.com)');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>