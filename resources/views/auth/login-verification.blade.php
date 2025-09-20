@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Xác thực đăng nhập
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="avatar-circle mb-3">
                            <i class="fas fa-user fa-2x text-primary"></i>
                        </div>
                        <h5 class="text-muted">Xin chào, {{ $user->name }}</h5>
                        <p class="text-muted small">
                            @if (session('success') && str_contains(session('success'), 'Đăng ký'))
                                Chúng tôi đã gửi mã xác thực 6 số đến email <strong>{{ $user->email }}</strong> để hoàn tất đăng ký
                            @else
                                Chúng tôi đã gửi mã xác thực 6 số đến email <strong>{{ $user->email }}</strong>
                            @endif
                        </p>
                        <div class="mt-2">
                            @if (session('success') && str_contains(session('success'), 'Đăng ký'))
                                <span class="badge bg-success">
                                    <i class="fas fa-user-plus me-1"></i>Đăng ký mới
                                </span>
                            @else
                                <span class="badge bg-info">
                                    <i class="fas fa-info-circle me-1"></i>Xác thực lần đầu
                                </span>
                            @endif
                        </div>
                    </div>

                    @if (session('verification_message'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ session('verification_message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form id="verificationForm">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="verification_code" class="form-label fw-bold">
                                <i class="fas fa-key me-2"></i>Mã xác thực
                            </label>
                            <div class="verification-input-group">
                                <input type="text" 
                                       class="form-control form-control-lg text-center verification-input" 
                                       id="verification_code" 
                                       name="verification_code" 
                                       maxlength="6" 
                                       placeholder="000000"
                                       required 
                                       autocomplete="off">
                                <div class="verification-dots"></div>
                            </div>
                            <div class="form-text text-center">
                                Nhập mã 6 số từ email của bạn
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg" id="verifyBtn">
                                <i class="fas fa-check me-2"></i>
                                @if (session('success') && str_contains(session('success'), 'Đăng ký'))
                                    Xác thực và hoàn tất đăng ký
                                @else
                                    Xác thực và đăng nhập
                                @endif
                            </button>
                        </div>

                        <div class="text-center">
                            <button type="button" class="btn btn-link text-decoration-none" id="resendBtn">
                                <i class="fas fa-paper-plane me-2"></i>
                                Gửi lại mã
                            </button>
                            
                            <span class="mx-2 text-muted">|</span>
                            
                            <a href="{{ route('login.verification.cancel') }}" class="btn btn-link text-decoration-none text-danger">
                                <i class="fas fa-times me-2"></i>
                                Hủy
                            </a>
                        </div>
                    </form>

                    @if($verificationInfo)
                        <div class="mt-4 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Mã có hiệu lực đến: {{ $verificationInfo['expires_at'] }}
                                </small>
                                <small class="text-muted" id="countdown">
                                    <i class="fas fa-hourglass-half me-1"></i>
                                    <span id="timeLeft">10:00</span>
                                </small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Bảo mật 2 lớp giúp bảo vệ tài khoản của bạn
                </small>
            </div>
        </div>
    </div>
</div>

<style>
.badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
}

.badge.bg-info {
    background: linear-gradient(135deg, #17a2b8, #138496) !important;
    color: white !important;
}

.badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
    color: white !important;
}
</style>

<style>
.avatar-circle {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
}

.verification-input-group {
    position: relative;
}

.verification-input {
    font-size: 1.5rem;
    font-weight: bold;
    letter-spacing: 0.5rem;
    padding-left: 1rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.verification-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.verification-dots {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
    display: flex;
    gap: 0.5rem;
}

.verification-dots::before,
.verification-dots::after {
    content: '';
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #dee2e6;
}

.verification-input:not(:placeholder-shown) + .verification-dots {
    display: none;
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
}

.btn-lg {
    padding: 12px 24px;
    font-weight: 600;
}

#countdown {
    font-weight: 600;
}

.verification-input:focus {
    transform: scale(1.02);
}

/* CSS cho thông báo thành công */
.success-animation {
    animation: bounceIn 0.8s ease-out;
}

.countdown-container {
    margin-top: 2rem;
}

.countdown-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 2rem;
    font-weight: bold;
    animation: pulse 1s infinite;
}

@keyframes bounceIn {
    0% {
        transform: scale(0.3);
        opacity: 0;
    }
    50% {
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const verificationInput = document.getElementById('verification_code');
    const verifyBtn = document.getElementById('verifyBtn');
    const resendBtn = document.getElementById('resendBtn');
    const countdownElement = document.getElementById('countdown');
    const timeLeftElement = document.getElementById('timeLeft');
    
    let countdownInterval;
    let timeLeft = 600; // 10 phút

    // Tự động focus vào input
    verificationInput.focus();

    // Chỉ cho phép nhập số
    verificationInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Xử lý form submission
    document.getElementById('verificationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const code = verificationInput.value;
        if (code.length !== 6) {
            showAlert('danger', 'Vui lòng nhập đủ 6 số');
            return;
        }

        // Disable form và button
        verifyBtn.disabled = true;
        verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xác thực...';
        verificationInput.disabled = true;

        // Gửi request xác thực
        fetch('{{ route("login.verify") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                verification_code: code
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hiển thị thông báo thành công
                showSuccessMessage(data.message, data.user_name);
                
                // Đợi 3 giây rồi điều hướng
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 3000);
            } else {
                // Hiển thị lỗi
                showAlert('danger', data.message);
                
                // Enable lại form
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="fas fa-check me-2"></i>Xác thực và đăng nhập';
                verificationInput.disabled = false;
                verificationInput.focus();
            }
        })
        .catch(error => {
            showAlert('danger', 'Có lỗi xảy ra, vui lòng thử lại');
            
            // Enable lại form
            verifyBtn.disabled = false;
            verifyBtn.innerHTML = '<i class="fas fa-check me-2"></i>Xác thực và đăng nhập';
            verificationInput.disabled = false;
            verificationInput.focus();
        });
    });

    // Xử lý gửi lại mã
    resendBtn.addEventListener('click', function() {
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';
        
        fetch('{{ route("login.verification.resend") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hiển thị thông báo thành công
                showAlert('success', data.message);
                // Reset countdown
                resetCountdown();
            } else {
                showAlert('danger', data.message);
            }
        })
        .catch(error => {
            showAlert('danger', 'Có lỗi xảy ra, vui lòng thử lại');
        })
        .finally(() => {
            resendBtn.disabled = false;
            resendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Gửi lại mã';
        });
    });

    // Hiển thị thông báo
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        cardBody.insertBefore(alertDiv, cardBody.firstChild);
        
        // Tự động ẩn sau 5 giây
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    // Hiển thị thông báo thành công với countdown
    function showSuccessMessage(message, userName) {
        // Ẩn form
        document.getElementById('verificationForm').style.display = 'none';
        
        // Tạo thông báo thành công
        const successDiv = document.createElement('div');
        successDiv.className = 'text-center py-5';
        successDiv.innerHTML = `
            <div class="success-animation mb-4">
                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
            </div>
            <h3 class="text-success mb-3">Xác thực thành công!</h3>
            <p class="text-muted mb-2">Xin chào, <strong>${userName}</strong></p>
            <p class="text-muted mb-4">${message}</p>
            <p class="text-muted small">
                @if (session('success') && str_contains(session('success'), 'Đăng ký'))
                    Chào mừng bạn đến với Furniture Shop! 🎉
                @endif
            </p>
            <div class="countdown-container">
                <div class="countdown-circle">
                    <span id="countdownNumber">3</span>
                </div>
                <p class="text-muted mt-2">Điều hướng trong <span id="countdownText">3</span> giây...</p>
            </div>
        `;
        
        const cardBody = document.querySelector('.card-body');
        cardBody.innerHTML = '';
        cardBody.appendChild(successDiv);
        
        // Bắt đầu countdown
        startSuccessCountdown();
    }

    // Countdown cho thông báo thành công
    function startSuccessCountdown() {
        let countdown = 3;
        const countdownNumber = document.getElementById('countdownNumber');
        const countdownText = document.getElementById('countdownText');
        
        const countdownInterval = setInterval(() => {
            countdown--;
            countdownNumber.textContent = countdown;
            countdownText.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                countdownNumber.textContent = '0';
                countdownText.textContent = 'Đang điều hướng...';
            }
        }, 1000);
    }

    // Countdown timer
    function startCountdown() {
        countdownInterval = setInterval(() => {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timeLeftElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                clearInterval(countdownInterval);
                timeLeftElement.textContent = 'Hết hạn';
                timeLeftElement.style.color = '#dc3545';
                verifyBtn.disabled = true;
                verificationInput.disabled = true;
            }
        }, 1000);
    }

    function resetCountdown() {
        clearInterval(countdownInterval);
        timeLeft = 600;
        startCountdown();
    }

    // Bắt đầu countdown nếu có thông tin verification
    if (countdownElement) {
        startCountdown();
    }
});
</script>
@endsection
