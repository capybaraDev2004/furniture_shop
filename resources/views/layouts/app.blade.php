<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name'))</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  
  <style>
    /* Import Google Fonts hiện đại */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    * {
      font-family: 'Inter', sans-serif;
    }
    
    /* Navigation styles */
    .navbar-brand {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: 0 0 30px rgba(102, 126, 234, 0.3);
    }
    
    .nav-link {
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      font-size: 0.95rem;
    }
    
    .nav-link:hover {
      color: #667eea !important;
      transform: translateY(-2px);
    }
    
    .auth-buttons .btn {
      border-radius: 20px;
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      font-size: 0.9rem;
    }
    
    .auth-buttons .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .user-menu {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    }
    
    .auth-dropdown .dropdown-toggle::after {
      display: none;
    }
    
    .auth-dropdown .dropdown-menu {
      min-width: 220px;
      padding: 1rem;
      border: none;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .auth-dropdown .dropdown-item {
      padding: 0.875rem 1.25rem;
      border-radius: 12px;
      transition: all 0.3s ease;
      margin-bottom: 0.5rem;
      font-weight: 500;
      font-size: 0.9rem;
    }
    
    .auth-dropdown .dropdown-item:hover {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      transform: translateX(8px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    .auth-dropdown .dropdown-item:last-child {
      margin-bottom: 0;
    }
    
    /* Navbar styling hiện đại */
    .navbar {
      background: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(20px) !important;
      -webkit-backdrop-filter: blur(20px) !important;
      border-bottom: 1px solid rgba(229, 231, 235, 0.3) !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
    }
    
    /* Footer styling hiện đại */
    .footer {
      background: #212529;
      color: white;
      position: relative;
      overflow: hidden;
    }
    
    .footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
      opacity: 0.5;
    }
    
    .footer-content {
      position: relative;
      z-index: 1;
    }
    
    .footer-section {
      margin-bottom: 2rem;
    }
    
    .footer-section h5 {
      color: #fbbf24;
      font-weight: 700;
      margin-bottom: 1.5rem;
      font-size: 1.1rem;
      position: relative;
    }
    
    .footer-section h5::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 40px;
      height: 3px;
      background: linear-gradient(90deg, #fbbf24, #f59e0b);
      border-radius: 2px;
    }
    
    .footer-section p,
    .footer-section a {
      color: #cbd5e1;
      text-decoration: none;
      transition: all 0.3s ease;
      margin-bottom: 0.5rem;
      display: block;
    }
    
    .footer-section a:hover {
      color: #fbbf24;
      transform: translateX(5px);
    }
    
    .footer-contact-item {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      transition: all 0.3s ease;
    }
    
    .footer-contact-item:hover {
      background: rgba(255, 255, 255, 0.1);
      transform: translateY(-2px);
    }
    
    .footer-contact-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #fbbf24, #f59e0b);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      color: white;
      font-size: 1.1rem;
    }
    
    .footer-contact-text {
      flex: 1;
    }
    
    .footer-contact-text strong {
      color: #fbbf24;
      font-weight: 600;
    }
    
    /* Social media links căn giữa */
    .footer-social-links {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
      justify-content: center;
      align-items: center;
    }
    
    .footer-social-link {
      width: 45px;
      height: 45px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #cbd5e1;
      font-size: 1.2rem;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .footer-social-link:hover {
      background: linear-gradient(135deg, #fbbf24, #f59e0b);
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3);
    }
    
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 2rem;
      margin-top: 2rem;
      text-align: center;
    }
    
    .footer-bottom p {
      color: #94a3b8;
      margin: 0;
    }
    
    .footer-category-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .footer-category-list li {
      margin-bottom: 0.75rem;
    }
    
    .footer-category-list a {
      color: #cbd5e1;
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;t
      padding: 0.5rem 0;
    }
    
    .footer-category-list a::before {
      content: '▶';
      color: #fbbf24;
      margin-right: 0.75rem;
      font-size: 0.8rem;
      transition: all 0.3s ease;
    }
    
    .footer-category-list a:hover {
      color: #fbbf24;
      transform: translateX(8px);
    }
    
    .footer-category-list a:hover::before {
      transform: translateX(3px);
    }
    
    @media (max-width: 768px) {
      .footer-section {
        text-align: center;
        margin-bottom: 2.5rem;
      }
      
      .footer-section h5::after {
        left: 50%;
        transform: translateX(-50%);
      }
      
      .footer-contact-item {
        flex-direction: column;
        text-align: center;
        padding: 1rem;
      }
      
      .footer-contact-icon {
        margin-right: 0;
        margin-bottom: 1rem;
      }
      
      .footer-social-links {
        justify-content: center;
      }
    }
  </style>
  @stack('styles')
</head>
<body class="bg-light">
<!-- Navigation mới với icon đẹp -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand" href="{{ route('shop.home') }}">
      <i class="fas fa-couch me-2"></i>Nội Thất Premium
    </a>
    
    <!-- Toggle button -->
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div id="nav" class="collapse navbar-collapse">
      <!-- Menu chính -->
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('shop.home') }}">
            <i class="fas fa-home me-1"></i>Trang chủ
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('shop.products.index') }}">
            <i class="fas fa-th-large me-1"></i>Sản phẩm
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('news.index') }}">
            <i class="fas fa-newspaper me-1"></i>Tin tức
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('faqs.index') }}">
            <i class="fas fa-question-circle me-1"></i>FAQ
          </a>
        </li>
        <li class="nav-item">
          @auth
          <a class="nav-link" href="{{ route('cart.index') }}">
            <i class="fas fa-shopping-cart me-1"></i>Giỏ hàng
          </a>
          @else
          <a class="nav-link js-requires-auth" href="#" data-requires-auth="true">
            <i class="fas fa-shopping-cart me-1"></i>Giỏ hàng
          </a>
          @endauth
        </li>
        @auth
        <li class="nav-item">
          <a class="nav-link" href="{{ route('chat.customer') }}" target="_blank">
            <i class="fas fa-comments me-1"></i>Tư vấn
          </a>
        </li>
        @endauth
        @auth
          @if(auth()->user()->is_admin)
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-shield me-1"></i>Quản trị
              </a>
              <ul class="dropdown-menu user-menu">
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                  <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">
                  <i class="fas fa-box me-2"></i>Sản phẩm
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">
                  <i class="fas fa-folder me-2"></i>Danh mục
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.news.index') }}">
                  <i class="fas fa-newspaper me-2"></i>Tin tức
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.faqs.index') }}">
                  <i class="fas fa-question-circle me-2"></i>FAQ
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">
                  <i class="fas fa-receipt me-2"></i>Đơn hàng
                </a></li>
                <li><a class="dropdown-item" href="{{ route('admin.chat') }}" target="_blank">
                  <i class="fas fa-comments me-2"></i>Chat khách hàng
                </a></li>
              </ul>
            </li>
          @endif
        @endauth
      </ul>
      
      <!-- Nút đăng nhập/đăng ký hoặc thông tin user -->
      <div class="auth-buttons">
        @auth
          <!-- User đã đăng nhập -->
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="fas fa-user-circle me-1"></i>{{ auth()->user()->name }}
            </button>
            <ul class="dropdown-menu user-menu">
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="fas fa-key me-2"></i>Đổi mật khẩu
              </a></li>
              <li><a class="dropdown-item" href="{{ route('addresses.index') }}">
                <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ của tôi
              </a></li>
              <li><a class="dropdown-item" href="{{ route('orders.index') }}">
                <i class="fas fa-shopping-bag me-2"></i>Đơn hàng của tôi
              </a></li>
              <li><a class="dropdown-item" href="{{ route('favorites.index') }}">
                <i class="fas fa-heart me-2 text-danger"></i>Yêu thích
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                  @csrf
                  <button class="dropdown-item text-danger" type="submit">
                    <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                  </button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <!-- User chưa đăng nhập - Dropdown menu -->
          <div class="dropdown auth-dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="fas fa-user-circle me-1"></i>Tài khoản
            </button>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" href="{{ route('login') }}">
                  <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('register') }}">
                  <i class="fas fa-user-plus me-2"></i>Đăng ký
                </a>
              </li>
            </ul>
          </div>
        @endauth
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">
  @yield('content')
</main>

<!-- Footer hiện đại với thông tin đầy đủ -->
<footer class="footer py-5">
  <div class="container footer-content">
    <div class="row">
      <!-- Thông tin công ty -->
      <div class="col-lg-4 col-md-6 footer-section">
        <h5><i class="fas fa-couch me-2"></i>Nội Thất Premium</h5>
        <p class="mb-3">Tạo nên không gian sống hoàn hảo với những sản phẩm nội thất cao cấp, thiết kế hiện đại và chất lượng vượt trội.</p>
        
        <!-- Thông tin liên hệ -->
        <div class="footer-contact-item">
          <div class="footer-contact-icon">
            <i class="fas fa-phone"></i>
          </div>
          <div class="footer-contact-text">
            <strong>Hotline:</strong><br>
            <span>1900 1234</span>
          </div>
        </div>
        
        <div class="footer-contact-item">
          <div class="footer-contact-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <div class="footer-contact-text">
            <strong>Email:</strong><br>
            <span>info@noithat.vn</span>
          </div>
        </div>
        
        <div class="footer-contact-item">
          <div class="footer-contact-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <div class="footer-contact-text">
            <strong>Địa chỉ:</strong><br>
            <span>123 Nguyễn Văn Cừ, Q1, TP.HCM</span>
          </div>
        </div>
        
        <!-- Mạng xã hội - CĂN GIỮA -->
        <div class="footer-social-links d-flex justify-content-center align-items-center">
          <a href="#" class="footer-social-link" title="Facebook" style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="footer-social-link" title="Instagram" style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="footer-social-link" title="YouTube" style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <i class="fab fa-youtube"></i>
          </a>
          <a href="#" class="footer-social-link" title="Zalo" style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <i class="fas fa-comments"></i>
          </a>
        </div>
      </div>
      
      <!-- Danh mục sản phẩm -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5><i class="fas fa-th-large me-2"></i>Sản Phẩm</h5>
        <ul class="footer-category-list">
          <li><a href="#">Giường Ngủ</a></li>
          <li><a href="#">Tủ Quần Áo</a></li>
          <li><a href="#">Tủ Bếp</a></li>
          <li><a href="#">Bàn Ghế</a></li>
          <li><a href="#">Sofa</a></li>
          <li><a href="#">Tủ Trang Trí</a></li>
        </ul>
      </div>
      
      <!-- Dịch vụ -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5><i class="fas fa-cogs me-2"></i>Dịch Vụ</h5>
        <ul class="footer-category-list">
          <li><a href="#">Tư Vấn Thiết Kế</a></li>
          <li><a href="#">Giao Hàng Lắp Đặt</a></li>
          <li><a href="#">Bảo Hành</a></li>
          <li><a href="#">Hỗ Trợ 24/7</a></li>
          <li><a href="#">Thanh Toán Trả Góp</a></li>
          <li><a href="#">Dịch Vụ Sửa Chữa</a></li>
        </ul>
      </div>
      
      <!-- Hỗ trợ khách hàng -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5><i class="fas fa-headset me-2"></i>Hỗ Trợ</h5>
        <ul class="footer-category-list">
          <li><a href="#">Hướng Dẫn Mua Hàng</a></li>
          <li><a href="#">Chính Sách Đổi Trả</a></li>
          <li><a href="#">Chính Sách Bảo Hành</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Liên Hệ</a></li>
          <li><a href="#">Phản Hồi</a></li>
        </ul>
      </div>
      
      <!-- Thông tin thêm -->
      <div class="col-lg-2 col-md-6 footer-section">
        <h5><i class="fas fa-info-circle me-2"></i>Thông Tin</h5>
        <ul class="footer-category-list">
          <li><a href="#">Về Chúng Tôi</a></li>
          <li><a href="#">Tin Tức</a></li>
          <li><a href="#">Tuyển Dụng</a></li>
          <li><a href="#">Đối Tác</a></li>
          <li><a href="#">Showroom</a></li>
          <li><a href="#">Liên Kết</a></li>
        </ul>
      </div>
    </div>
    
    <!-- Footer bottom -->
    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-12 text-center">
          <p>&copy; 2025 Nội Thất Premium. Tất cả quyền được bảo lưu.</p>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Modal đăng nhập cho khách (Bootstrap) -->
@guest
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginModalLabel"><i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để tiếp tục</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('login') }}" id="quickLoginForm">
          @csrf
          <div class="mb-3">
            <label for="modalEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="modalEmail" name="email" required>
          </div>
          <div class="mb-3">
            <label for="modalPassword" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="modalPassword" name="password" required>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('register') }}" class="small">Chưa có tài khoản? Đăng ký</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt me-2"></i>Đăng nhập</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>
@endguest

@auth
<!-- Modal Đổi mật khẩu -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasswordLabel"><i class="fas fa-key me-2"></i>Đổi mật khẩu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="changePasswordForm" method="POST" action="{{ route('profile.change-password') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Mật khẩu hiện tại</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mật khẩu mới</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Xác nhận mật khẩu mới</label>
            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endauth

<!-- Toast Notification -->
<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Toast notification system
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toast-container');
    const toastId = 'toast-' + Date.now();
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 3000
    });
    
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
}

// Handle favorite buttons with AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Hiển thị toast nếu có session flash (success/error) từ server, ví dụ sau khi logout
    @if(session('success'))
      showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
      showToast(@json(session('error')), 'danger');
    @endif
    // Đổi mật khẩu qua AJAX để UX mượt mà
    const changePasswordForm = document.getElementById('changePasswordForm');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.currentTarget;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: new FormData(form)
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    showToast(data.message, 'success');
                    form.reset();
                    const modalEl = document.getElementById('changePasswordModal');
                    if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                } else {
                    // Hiển thị thông báo lỗi từ server
                    const msg = data && data.message ? data.message : 'Đổi mật khẩu không thành công';
                    showToast(msg, 'danger');
                }
            } catch (err) {
                showToast('Có lỗi xảy ra. Vui lòng thử lại.', 'danger');
            } finally {
                submitBtn.disabled = false; submitBtn.innerHTML = originalHtml;
            }
        });
    }
    // Handle add to favorites
    document.querySelectorAll('form[action*="favorites/add"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const originalContent = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Change button to filled heart
                    button.innerHTML = '<i class="fas fa-heart"></i>';
                    button.classList.remove('btn-outline-danger');
                    button.classList.add('btn-danger');
                }
            })
            .catch(error => {
                showToast('Có lỗi xảy ra!', 'danger');
                button.innerHTML = originalContent;
            })
            .finally(() => {
                button.disabled = false;
            });
        });
    });
    
    // Thêm vào giỏ hàng bằng AJAX (không reload trang)
    document.querySelectorAll('form[action*="cart"][action*="add"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>'; }

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(async (res) => {
                let data = null;
                try { data = await res.json(); } catch (err) { /* có thể server trả HTML nếu redirect */ }
                if (res.ok) {
                    const msg = data && data.message ? data.message : 'Đã thêm sản phẩm vào giỏ hàng';
                    showToast(msg, 'success');
                } else {
                    const msg = data && data.message ? data.message : 'Thêm vào giỏ hàng thất bại';
                    showToast(msg, 'danger');
                }
            })
            .catch(() => {
                showToast('Có lỗi xảy ra. Vui lòng thử lại.', 'danger');
            })
            .finally(() => {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalHtml; }
            });
        });
    });

    // Handle remove from favorites
    document.querySelectorAll('form[action*="favorites/remove"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            
            // Check if button exists
            if (!button) {
                console.error('Button not found in form');
                return;
            }
            
            const originalContent = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            fetch(this.action, {
                method: 'DELETE',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    
                    // Find the product card container
                    const productCard = this.closest('.col-6, .col-md-4, .col-lg-3, .col-lg-4');
                    if (productCard) {
                        // Add fade out animation
                        productCard.style.transition = 'all 0.3s ease';
                        productCard.style.opacity = '0';
                        productCard.style.transform = 'scale(0.8)';
                        
                        setTimeout(() => {
                            productCard.remove();
                            
                            // Check if no more products left
                            const remainingCards = document.querySelectorAll('.col-6, .col-md-4, .col-lg-3, .col-lg-4');
                            if (remainingCards.length === 0) {
                                // Show empty state
                                const container = document.querySelector('.row.g-4');
                                if (container) {
                                    container.innerHTML = '<div class="col-12"><div class="text-center text-muted py-5"><i class="fas fa-heart-broken fa-3x mb-3"></i><h4>Danh sách yêu thích trống</h4><p>Bạn chưa thêm sản phẩm nào vào yêu thích.</p></div></div>';
                                }
                            }
                        }, 300);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Có lỗi xảy ra!', 'danger');
                if (button) {
                    button.innerHTML = originalContent;
                }
            })
            .finally(() => {
                if (button) {
                    button.disabled = false;
                }
            });
        });
    });
});
</script>
@stack('scripts')

@guest
<script>
  // Hiển thị modal đăng nhập khi người dùng chưa đăng nhập cố gắng thực hiện hành động cần auth
  document.addEventListener('DOMContentLoaded', function() {
    const loginModalEl = document.getElementById('loginModal');
    if (!loginModalEl) return;
    const loginModal = new bootstrap.Modal(loginModalEl);

    // Bắt các click vào phần tử có class js-requires-auth
    document.querySelectorAll('.js-requires-auth,[data-requires-auth="true"]').forEach(function(el) {
      el.addEventListener('click', function(e) {
        e.preventDefault();
        loginModal.show();
      });
    });

    // Bắt các submit form cần auth
    document.querySelectorAll('form.requires-auth').forEach(function(form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        loginModal.show();
      });
    });
  });
</script>
@endguest
</body>
</html>