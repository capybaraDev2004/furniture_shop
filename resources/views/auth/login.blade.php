@extends('layouts.app')

@section('title', 'Đăng nhập - Nội Thất Premium')

@section('content')
<div class="login-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card bg-white rounded-4 shadow-lg p-5">
                    <!-- Logo và tiêu đề -->
                    <div class="text-center mb-4">
                        <div class="logo-icon mx-auto mb-3">
                            <i class="fas fa-couch"></i>
                        </div>
                        <h2 class="login-title fw-bold text-dark">Đăng Nhập</h2>
                        <p class="text-muted">Vui lòng đăng nhập để tiếp tục</p>
                    </div>

                    <!-- Form đăng nhập -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <!-- Email -->
                        <div class="form-group mb-3">
                            <label for="email" class="form-label fw-semibold text-dark">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" 
                                       class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="Nhập email của bạn"
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mật khẩu -->
                        <div class="form-group mb-4">
                            <label for="password" class="form-label fw-semibold text-dark">
                                <i class="fas fa-lock me-1"></i>Mật khẩu
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Nhập mật khẩu"
                                       required>
                                <button class="btn btn-outline-secondary border-start-0" 
                                        type="button" 
                                        id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ghi nhớ đăng nhập -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>

                        <!-- Nút đăng nhập -->
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng Nhập
                        </button>

                    <div class="text-center text-muted my-3">Hoặc</div>

                    <!-- Đăng nhập với Google -->
                    <a href="{{ route('auth.google.redirect') }}" class="btn btn-outline-danger w-100 py-3 fw-bold rounded-pill mb-3">
                        <i class="fab fa-google me-2"></i> Đăng nhập với Google
                    </a>

                        <!-- Quên mật khẩu -->
                        <div class="text-center">
                            <a href="#" class="text-decoration-none text-muted">
                                <small>Quên mật khẩu?</small>
                            </a>
                        </div>
                    </form>

                    <!-- Đăng ký tài khoản -->
                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted mb-0">
                            Chưa có tài khoản? 
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Đăng ký ngay</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.login-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 80vh;
    display: flex;
    align-items: center;
}

.login-card {
    border: none;
    border-radius: 20px;
}

.logo-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.login-title {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.form-label {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.input-group-text {
    border: 2px solid #e9ecef;
    border-right: none;
}

.form-control {
    border: 2px solid #e9ecef;
    border-left: none;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-outline-secondary {
    border: 2px solid #e9ecef;
    border-left: none;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
}

.btn-outline-danger {
    border-width: 2px;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.invalid-feedback {
    font-size: 0.85rem;
    margin-top: 0.25rem;
}
</style>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>
@endsection
