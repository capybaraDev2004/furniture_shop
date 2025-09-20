@extends('layouts.app')

@section('title', 'Nội Thất Premium - Trang chủ')

@section('content')
<!-- Hero Section - Thiết kế như ảnh -->
<div class="hero-section">
    <div class="container-fluid px-0">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">
                        <i class="fas fa-home me-2"></i>Nội Thất Cao Cấp
                    </div>
                    <h1 class="hero-title mb-4 text-center">
                        <span class="text-dark">Tạo Không Gian</span><br>
                        <span class="text-primary">Sống Hoàn Hảo</span>
                    </h1>
                    <p class="hero-description text-muted mb-5">
                        Khám phá bộ sưu tập giường và tủ cao cấp, thiết kế hiện đại với chất lượng vượt trội. Biến ngôi nhà của bạn thành không gian sống lý tưởng.
                    </p>
                    <div class="hero-buttons d-flex gap-3 mb-5">
                        <a href="#products" class="btn btn-primary btn-lg px-4 py-3 rounded-pill shadow-sm">
                            Khám Phá Ngay
                            <i class="fas fa-chevron-down ms-2"></i>
                        </a>
                        <a href="#consultation" class="btn btn-outline-secondary btn-lg px-4 py-3 rounded-pill">
                            Tư Vấn Miễn Phí
                        </a>
                    </div>
                    <div class="hero-features d-flex gap-4">
                        <div class="feature-item text-center">
                            <div class="feature-icon bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                <i class="fas fa-truck"></i>
                            </div>
                            <p class="text-muted mb-0 small">Giao Hàng Miễn Phí</p>
                        </div>
                        <div class="feature-item text-center">
                            <div class="feature-icon bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <p class="text-muted mb-0 small">Bảo Hành 5 Năm</p>
                        </div>
                        <div class="feature-item text-center">
                            <div class="feature-icon bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                <i class="fas fa-arrow-rotate-left"></i>
                            </div>
                            <p class="text-muted mb-0 small">Đổi Trả 30 Ngày</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-container">
                    <!-- Ảnh hero chính -->
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Nội thất cao cấp" 
                         class="hero-main-image">
                    
                    <!-- Logo thương hiệu -->
                    <div class="brand-logo-overlay">
                        <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80" 
                             alt="Logo Premium" 
                             class="brand-logo">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About Section - Thiết kế như ảnh -->
<div class="about-section py-8">
    <div class="container-fluid px-0">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-content">
                    <div class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">
                        Về Chúng Tôi
                    </div>
                    <h2 class="about-title mb-4">
                        <span class="text-dark">15 Năm Kinh Nghiệm</span><br>
                        <span class="text-primary">Tạo Nên Sự Khác Biệt</span>
                    </h2>
                    <p class="about-description text-muted mb-4">
                        Chúng tôi tự hào là đơn vị tiên phong trong lĩnh vực nội thất cao cấp tại Việt Nam. Với đội ngũ thiết kế chuyên nghiệp và xưởng sản xuất hiện đại, chúng tôi cam kết mang đến những sản phẩm chất lượng tốt nhất cho khách hàng.
                    </p>
                    <div class="stats-row row g-3">
                        <div class="col-6">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm text-center">
                                <h3 class="text-primary fw-bold mb-1">10,000+</h3>
                                <p class="text-muted mb-0 small">Khách Hàng Hài Lòng</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card bg-white rounded-3 p-3 shadow-sm text-center">
                                <h3 class="text-success fw-bold mb-1">500+</h3>
                                <p class="text-muted mb-0 small">Sản Phẩm Đa Dạng</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image-container position-relative">
                    <!-- Ảnh về chúng tôi -->
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Xưởng sản xuất nội thất" 
                         class="about-main-image">
                    
                    <!-- Chứng nhận ISO -->
                    <div class="iso-certification position-absolute bottom-0 end-0">
                        <div class="cert-card bg-white rounded-3 p-3 shadow-sm d-flex align-items-center">
                            <div class="cert-icon bg-warning-subtle text-warning rounded-circle me-3">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Chứng Nhận ISO</h6>
                                <p class="text-muted mb-0 small">Chất lượng quốc tế</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Logo chứng nhận -->
                    <div class="cert-logo position-absolute top-0 start-0 m-3">
                        <img src="https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80" 
                             alt="Logo chứng nhận" 
                             class="cert-logo-img">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products Section -->
<div id="products" class="products-section py-8 bg-light">
    <div class="container-fluid px-0">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold mb-3">️ Bộ Sưu Tập Cao Cấp</h2>
            <p class="section-subtitle text-muted">Những sản phẩm nổi bật được lựa chọn kỹ lưỡng</p>
        </div>
        
        <div class="row g-4">
            @php
                $featuredProducts = \App\Models\Product::with('category')->take(6)->get();
            @endphp
            
            @forelse($featuredProducts as $product)
            <div class="col-lg-4 col-md-6">
                <div class="product-card bg-white rounded-4 shadow-lg h-100 overflow-hidden border-0">
                    <div class="product-image-container position-relative">
                        @if($product->image)
                            <img src="{{ $product->image }}" class="w-100" alt="{{ $product->name }}" style="height: 280px; object-fit: cover;">
                        @else
                            <!-- Ảnh mặc định cho sản phẩm -->
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                 class="w-100" alt="Sản phẩm mẫu" style="height: 280px; object-fit: cover;">
                        @endif
                        
                        <!-- Badge giảm giá nổi bật -->
                        @if($product->has_discount)
                        <div class="discount-badge position-absolute top-0 start-0 m-3">
                            <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill shadow">
                                <i class="fas fa-fire me-1"></i>{{ $product->discount_percentage }}% OFF
                            </span>
                        </div>
                        @endif
                        
                        <!-- Nút yêu thích -->
                        <div class="favorite-btn position-absolute top-0 end-0 m-3">
                            @auth
                            @php $isFav = isset($favoriteIds) && in_array($product->id, $favoriteIds); @endphp
                            <form action="{{ route('favorites.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn {{ $isFav ? 'btn-danger' : 'btn-light' }} btn-sm rounded-circle shadow-sm" title="{{ $isFav ? 'Đã yêu thích' : 'Thêm vào yêu thích' }}">
                                    <i class="fas fa-heart {{ $isFav ? 'text-white' : 'text-danger' }}"></i>
                                </button>
                            </form>
                            @else
                            <button type="button" class="btn btn-light btn-sm rounded-circle shadow-sm js-requires-auth" data-requires-auth="true" title="Thêm vào yêu thích">
                                <i class="fas fa-heart text-danger"></i>
                            </button>
                            @endauth
                        </div>
                        
                        <!-- Overlay khi hover -->
                        <div class="product-overlay d-flex align-items-center justify-content-center">
                            <div class="overlay-buttons d-flex gap-2">
                                <a href="{{ route('shop.product.show', $product->slug ?? $product->id) }}" class="btn btn-primary rounded-pill px-4">
                                    <i class="fas fa-eye me-2"></i>Xem chi tiết
                                </a>
                                @if($product->stock > 0)
                                    @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success rounded-pill px-4">
                                            <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                        </button>
                                    </form>
                                    @else
                                    <button type="button" class="btn btn-success rounded-pill px-4 js-requires-auth" data-requires-auth="true">
                                        <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ
                                    </button>
                                    @endauth
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-body p-4">
                        <!-- Tên sản phẩm -->
                        <h5 class="product-title fw-bold mb-2 text-dark">{{ $product->name }}</h5>
                        
                        <!-- Mô tả sản phẩm -->
                        <p class="product-description text-muted mb-3">{{ Str::limit($product->description, 100) }}</p>
                        
                        <!-- Thông tin giá và danh mục -->
                        <div class="product-footer d-flex justify-content-between align-items-center mb-3">
                            <div class="price-info">
                                @if($product->has_discount)
                                    <span class="price fw-bold text-primary fs-4">{{ number_format((float)($product->current_price ?? 0), 0, ',', '.') }} VNĐ</span>
                                    <small class="text-muted text-decoration-line-through d-block fs-6">{{ number_format((float)($product->original_price ?? 0), 0, ',', '.') }} VNĐ</small>
                                @else
                                    <span class="price fw-bold text-primary fs-4">{{ number_format((float)($product->current_price ?? 0), 0, ',', '.') }} VNĐ</span>
                                @endif
                            </div>
                            <span class="category-badge badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">{{ $product->category->name ?? 'N/A' }}</span>
                        </div>
                        
                        <!-- Thông tin kho hàng -->
                        <div class="stock-info mb-3">
                            @if($product->stock > 0)
                                <div class="d-flex align-items-center text-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <small>Còn hàng ({{ $product->stock }})</small>
                                </div>
                            @else
                                <div class="d-flex align-items-center text-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <small>Hết hàng</small>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Nút thêm vào giỏ hàng và yêu thích -->
                        <div class="product-actions">
                            @if($product->stock > 0)
                                <div class="d-flex gap-2">
                                    @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold">
                                            <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                                        </button>
                                    </form>
                                    <form action="{{ route('favorites.add', $product->id) }}" method="POST">
                                        @csrf
                                        @php $isFav = isset($favoriteIds) && in_array($product->id, $favoriteIds); @endphp
                                        <button type="submit" class="btn {{ $isFav ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill" title="{{ $isFav ? 'Đã yêu thích' : 'Thêm vào yêu thích' }}" style="width:52px">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </form>
                                    @else
                                    <button type="button" class="btn btn-success rounded-pill flex-grow-1 py-2 fw-bold js-requires-auth" data-requires-auth="true">
                                        <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                                    </button>
                                    <button type="button" class="btn btn-outline-danger rounded-pill js-requires-auth" data-requires-auth="true" title="Thêm vào yêu thích" style="width:52px"><i class="fas fa-heart"></i></button>
                                    @endauth
                                </div>
                            @else
                                <!-- Hiển thị thông báo hết hàng -->
                                <div class="out-of-stock-notice text-center p-3">
                                    <span class="badge bg-danger fs-6 w-100 rounded-pill">
                                        <i class="fas fa-exclamation-triangle me-2"></i>Hết hàng
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="empty-state p-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h4>Chưa có sản phẩm</h4>
                    <p class="text-muted">Chúng tôi đang chuẩn bị những sản phẩm tuyệt vời cho bạn</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('shop.products.index') }}" class="btn btn-outline-primary btn-lg px-5 rounded-pill">Xem Tất Cả Sản Phẩm</a>
        </div>
    </div>
</div>

<!-- Consultation Section - Thiết kế như ảnh -->
<div id="consultation" class="consultation-section py-8">
    <div class="container-fluid px-0">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="consultation-header text-center mb-5">
                    <div class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">
                        Liên Hệ
                    </div>
                    <h2 class="consultation-title fw-bold mb-3">Tư Vấn Miễn Phí</h2>
                    <p class="consultation-description text-muted">
                        Đội ngũ chuyên gia của chúng tôi sẵn sàng tư vấn và hỗ trợ bạn tìm ra giải pháp nội thất hoàn hảo nhất.
                    </p>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="contact-card bg-white rounded-3 p-4 shadow-sm text-center h-100">
                            <div class="contact-icon bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-phone fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Hotline</h5>
                            <p class="text-muted small mb-2">Gọi ngay để được tư vấn</p>
                            <p class="contact-info text-primary fw-bold fs-5 mb-0">1900 1234</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="contact-card bg-white rounded-3 p-4 shadow-sm text-center h-100">
                            <div class="contact-icon bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Email</h5>
                            <p class="text-muted small mb-2">Gửi yêu cầu qua email</p>
                            <p class="contact-info text-success fw-bold fs-6 mb-0">info@noithat.vn</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="contact-card bg-white rounded-3 p-4 shadow-sm text-center h-100">
                            <div class="contact-icon bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Showroom</h5>
                            <p class="text-muted small mb-2">Đến trực tiếp showroom</p>
                            <p class="contact-info text-warning fw-bold fs-6 mb-0">123 Nguyễn Văn Cừ, Q1, HCM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS chuyên nghiệp -->
<style>
/* Full-bleed: làm section tràn 2 bên, không viền trắng */
.hero-section,
.about-section,
.products-section,
.consultation-section {
    /* đẩy biên trái/phải ra sát mép màn hình, bất kể wrapper ở layout */
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
    width: 100vw;
    padding-left: 60px;
    padding-right: 60px;
}   

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.hero-content { padding: 2rem 0; }

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.1;
}

.hero-description { font-size: 1.1rem; line-height: 1.6; }

.hero-buttons .btn { transition: all 0.3s ease; }

.hero-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.hero-features { margin-top: 3rem; }

.feature-icon { width: 50px; height: 50px; font-size: 1.2rem; }

/* Hero Image Container */
.hero-image-container {
    position: relative;
    background: #f1f5f9;
    border-radius: 20px;
    height: 500px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.hero-main-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }

.hero-image-container:hover .hero-main-image { transform: scale(1.05); }

.brand-logo-overlay {
    position: absolute; top: 20px; right: 20px;
    background: rgba(255, 255, 255, 0.9);
    padding: 15px; border-radius: 15px; backdrop-filter: blur(10px);
}

.brand-logo { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }

/* About Section */
.about-section { background: #ffffff; }

.about-title { font-size: 2.5rem; font-weight: 700; line-height: 1.2; }

.about-description { font-size: 1.1rem; line-height: 1.7; }

.stat-card { transition: transform 0.3s ease; }
.stat-card:hover { transform: translateY(-5px); }

/* About Image Container */
.about-image-container {
    position: relative; background: #f1f5f9; border-radius: 20px;
    height: 400px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.about-main-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
.about-image-container:hover .about-main-image { transform: scale(1.05); }

.iso-certification { z-index: 10; }
.cert-card { max-width: 250px; }

.cert-icon {
    width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
}

.cert-logo { z-index: 10; }
.cert-logo-img {
    width: 60px; height: 60px; object-fit: cover; border-radius: 10px;
    background: white; padding: 5px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Products Section */
.section-title { font-size: 2.5rem; color: #1e293b; }
.section-subtitle { font-size: 1.1rem; }

.product-card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: none; position: relative; overflow: hidden;
}

.product-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
}

.product-image-container { position: relative; overflow: hidden; }
.product-image-container img { transition: transform 0.4s ease; }
.product-card:hover .product-image-container img { transform: scale(1.1); }

/* Badge giảm giá nổi bật */
.discount-badge .badge {
    font-weight: 700; text-shadow: 0 1px 2px rgba(0,0,0,0.3); animation: pulse 2s infinite;
}

@keyframes pulse { 0%{transform:scale(1);} 50%{transform:scale(1.05);} 100%{transform:scale(1);} }

/* Nút yêu thích */
.favorite-btn .btn { width: 40px; height: 40px; transition: all 0.3s ease; }
.favorite-btn .btn:hover { transform: scale(1.1); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

/* Overlay khi hover */
.product-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.7) 100%);
    opacity: 0; transition: all 0.4s ease; display: flex; align-items: center; justify-content: center;
}
.product-card:hover .product-overlay { opacity: 1; }

.overlay-buttons { transform: translateY(20px); transition: transform 0.4s ease; }
.product-card:hover .overlay-buttons { transform: translateY(0); }
.overlay-buttons .btn { font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.9rem; }

/* Thông tin sản phẩm */
.product-title {
    font-size: 1.1rem; line-height: 1.4; min-height: 3rem;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.product-description {
    font-size: 0.9rem; line-height: 1.5; min-height: 2.5rem;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}

/* Giá sản phẩm */
.price { text-shadow: 0 1px 2px rgba(0,0,0,0.1); }

/* Danh mục sản phẩm */
.category-badge { font-weight: 600; font-size: 0.8rem; }

/* Thông tin kho hàng */
.stock-info { padding: 0.5rem; background: #f8f9fa; border-radius: 0.5rem; border-left: 4px solid; }
.stock-info.text-success { border-left-color: #28a745; }
.stock-info.text-danger { border-left-color: #dc3545; }

/* Nút thêm vào giỏ hàng */
.product-actions .btn {
    font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.3s ease;
}
.product-actions .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }

/* Thông báo hết hàng */
.out-of-stock-notice .badge { font-weight: 600; padding: 0.75rem 1rem; }

/* Consultation Section */
.consultation-section { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); }
.consultation-title { font-size: 2.5rem; color: #1e293b; }

.contact-card { transition: all 0.3s ease; border: none; }
.contact-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }

.contact-icon { width: 80px; height: 80px; }
.contact-info { word-break: break-word; }

/* Footer: chạm 2 bên */
.footer { margin: 0; padding: 0; width: 100%; }
.footer .container-fluid { padding-left: 0; padding-right: 0; }

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title { font-size: 2.5rem; }
    .hero-features { flex-direction: column; gap: 2rem; }
    .about-title { font-size: 2rem; }
    .section-title { font-size: 2rem; }
    .hero-image-container, .about-image-container { height: 300px; margin-top: 2rem; }
    .brand-logo-overlay { top: 10px; right: 10px; padding: 10px; }
    .brand-logo { width: 60px; height: 60px; }
    .overlay-buttons { flex-direction: column; gap: 1rem; }
    .overlay-buttons .btn { width: 100%; }
}

/* Utility */
.py-8 { padding-top: 5rem; padding-bottom: 5rem; }
.min-vh-100 { min-height: 100vh; }

/* Smooth Scrolling */
html { scroll-behavior: smooth; }

/* Button & Card Hover Effects */
.btn { transition: all 0.3s ease; }
.btn:hover { transform: translateY(-2px); }
.card, .contact-card, .stat-card { transition: all 0.3s ease; }
.card:hover, .contact-card:hover, .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }

/* Gỡ giới hạn chiều rộng container-fluid trên trang này (full-width thực sự) */
.container-fluid { padding-left: 0; padding-right: 0; }
</style>
@endsection

