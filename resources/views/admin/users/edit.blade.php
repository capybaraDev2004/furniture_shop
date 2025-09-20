@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header với breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                    <i class="fas fa-users me-1"></i>Người dùng
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.users.show', $user) }}" class="text-decoration-none">
                    Chi tiết #{{ $user->id }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa</li>
        </ol>
    </nav>

    <!-- Tiêu đề trang -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2"></i>Chỉnh sửa người dùng
            </h1>
            <p class="text-muted mb-0">Cập nhật thông tin cho người dùng #{{ $user->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>Xem chi tiết
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-edit me-2 text-warning"></i>Thông tin người dùng
                    </h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Có lỗi xảy ra:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Thông tin cơ bản -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-user me-1 text-primary"></i>Tên đầy đủ
                                    </label>
                                    <input type="text" 
                                           name="name" 
                                           value="{{ old('name', $user->name) }}" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-envelope me-1 text-primary"></i>Email
                                    </label>
                                    <input type="email" 
                                           name="email" 
                                           value="{{ old('email', $user->email) }}" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Vai trò và quyền -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-user-tag me-1 text-primary"></i>Vai trò
                                    </label>
                                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="">Chọn vai trò</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Khách hàng</option>
                                        <option value="moderator" {{ old('role', $user->role) == 'moderator' ? 'selected' : '' }}>Điều hành viên</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold d-block">
                                        <i class="fas fa-shield-alt me-1 text-primary"></i>Quyền admin
                                    </label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               role="switch" 
                                               id="is_admin" 
                                               {{ old('is_admin', (int)$user->is_admin) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_admin">
                                            Đánh dấu để đặt tài khoản này là Admin
                                        </label>
                                    </div>
                                    <input type="hidden" 
                                           name="is_admin" 
                                           value="{{ old('is_admin', (int)$user->is_admin) ? 1 : 0 }}" 
                                           id="hidden_is_admin">
                                </div>
                            </div>

                            <!-- Mật khẩu -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-lock me-1 text-primary"></i>Mật khẩu mới
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               name="password" 
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Để trống nếu không muốn thay đổi">
                                        <button class="btn btn-outline-secondary" 
                                                type="button" 
                                                id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Để trống nếu không muốn thay đổi mật khẩu
                                    </small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nút hành động -->
                            <div class="col-12">
                                <hr class="my-4">
                                <div class="d-flex gap-3">
                                    <button type="submit" class="btn btn-warning btn-lg">
                                        <i class="fas fa-save me-2"></i>Lưu thay đổi
                                    </button>
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary btn-lg">
                                        <i class="fas fa-times me-2"></i>Hủy bỏ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript xử lý form -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý toggle mật khẩu
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.querySelector('input[name="password"]');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }

    // Xử lý đồng bộ giá trị is_admin
    const switchInput = document.getElementById('is_admin');
    const hiddenInput = document.getElementById('hidden_is_admin');
    
    if (switchInput && hiddenInput) {
        switchInput.addEventListener('change', function() {
            hiddenInput.value = this.checked ? 1 : 0;
        });
    }

    // Xử lý validation form
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
</script>

<!-- CSS tùy chỉnh -->
<style>
.user-edit-page {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    border-radius: 12px 12px 0 0 !important;
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item a {
    color: #667eea;
}

.breadcrumb-item.active {
    color: #6c757d;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    color: #495057;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #d1d5db;
    padding: 0.75rem;
    font-size: 0.95rem;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.input-group .btn {
    border-left: none;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.btn {
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.alert {
    border-radius: 10px;
    border: none;
}

.text-gray-800 {
    color: #2d3748 !important;
}

.shadow-sm {
    box-shadow: 0 2px 10px rgba(0,0,0,0.08) !important;
}

hr {
    border-color: #e9ecef;
    opacity: 0.5;
}
</style>
@endsection