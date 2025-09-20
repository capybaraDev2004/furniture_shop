@extends('layouts.app')

@section('title', 'Giỏ hàng - Nội Thất Premium')

@section('content')
<div class="cart-page py-5">
    <div class="container">
        <!-- Header -->
        <div class="cart-header text-center mb-4">
            <h1 class="cart-title fw-bold mb-3">
                <i class="fas fa-shopping-cart text-primary me-3"></i>
                Giỏ Hàng Của Bạn
            </h1>
            <p class="text-muted">Quản lý và thanh toán các sản phẩm đã chọn</p>
        </div>

        <!-- Thanh tìm kiếm sản phẩm trong giỏ -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="cart-search-bar position-relative d-flex align-items-center">
                    <i class="fas fa-search search-icon"></i>
                    <input id="cartSearch" type="text" class="form-control search-input" placeholder="Tìm sản phẩm trong giỏ..." oninput="filterCartItems(this.value)">
                    <button type="button" class="btn btn-link px-2 clear-btn" title="Xóa" onclick="document.getElementById('cartSearch').value=''; filterCartItems('');">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        @if(count($items) > 0)
            <!-- Giỏ hàng có sản phẩm -->
            <div class="row">
                <!-- Danh sách sản phẩm -->
                <div class="col-lg-8">
                    <div class="cart-items-container" id="cartItemsContainer">
                        @foreach($items as $item)
                        <div class="cart-item-card bg-white rounded-3 shadow-sm mb-3 position-relative" data-item-id="{{ $item['id'] }}" data-max="{{ (int) ($item['product']->stock ?? 99) }}">
                            <div class="row g-0 align-items-center">
                                <!-- Checkbox chọn sản phẩm ở đầu dòng -->
                                <div class="col-md-1 col-2">
                                    <div class="item-select-wrapper d-flex align-items-center justify-content-center h-100">
                                        <input class="form-check-input item-select pretty-checkbox" type="checkbox"
                                               id="select-{{ $item['id'] }}"
                                               data-cart-item-id="{{ $item['id'] }}"
                                               data-subtotal="{{ (int) $item['subtotal'] }}"
                                               aria-label="Chọn sản phẩm này để đặt hàng">
                                    </div>
                                </div>
                                <!-- Ảnh sản phẩm -->
                                <div class="col-md-3 col-10">
                                    <div class="cart-item-image">
                                        @if($item['product']->image)
                                            <img src="{{ $item['product']->image }}" 
                                                 alt="{{ $item['product']->name }}" 
                                                 class="w-100 h-100 object-fit-cover">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" 
                                                 alt="Sản phẩm mẫu" 
                                                 class="w-100 h-100 object-fit-cover">
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Thông tin sản phẩm -->
                                <div class="col-md-5">
                                    <div class="cart-item-details p-3">
                                        <div class="d-flex align-items-start justify-content-between">
                                            <h5 class="cart-item-title fw-bold mb-2 me-2">
                                                <a href="{{ route('shop.product.show', $item['product']->slug ?? $item['product']->id) }}" 
                                                   class="text-decoration-none text-dark">
                                                    {{ $item['product']->name }}
                                                </a>
                                            </h5>
                                        </div>
                                        <p class="cart-item-category text-muted mb-2">
                                            <i class="fas fa-tag me-1"></i>
                                            {{ $item['product']->category->name ?? 'N/A' }}
                                        </p>
                                        
                                        <!-- Giá sản phẩm -->
                                        <div class="cart-item-price mb-3">
                                            @if($item['product']->has_discount)
                                                <span class="current-price fw-bold text-primary fs-5">
                                                    {{ number_format($item['product']->current_price) }} VNĐ
                                                </span>
                                                <small class="original-price text-muted text-decoration-line-through ms-2">
                                                    {{ number_format($item['product']->original_price) }} VNĐ
                                                </small>
                                                <span class="badge bg-danger ms-2">{{ $item['product']->discount_percentage }}% OFF</span>
                                            @else
                                                <span class="current-price fw-bold text-primary fs-5">
                                                    {{ number_format($item['product']->current_price) }} VNĐ
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <!-- Số lượng -->
                                        <div class="cart-item-quantity">
                                            <label class="form-label fw-bold">Số lượng:</label>
                                            <div class="quantity-controls d-flex align-items-center">
                                                <button type="button" class="btn btn-outline-secondary btn-sm quantity-btn" data-action="dec"
                                                        onclick="updateQuantity({{ $item['id'] }}, -1)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" class="form-control quantity-input mx-2" 
                                                       value="{{ $item['quantity'] }}" min="1" max="{{ (int) ($item['product']->stock ?? 99) }}"
                                                       onchange="updateQuantity({{ $item['id'] }}, this.value, true)">
                                                <button type="button" class="btn btn-outline-secondary btn-sm quantity-btn" data-action="inc"
                                                        onclick="updateQuantity({{ $item['id'] }}, 1)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                            <div class="qty-hint text-danger small mt-1 d-none">Đã đạt giới hạn số lượng còn trong kho</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Tổng tiền và nút xóa -->
                                <div class="col-md-3">
                                    <div class="cart-item-actions p-3 text-end">
                                        <div class="cart-item-subtotal mb-3">
                                            <span class="subtotal-label text-muted">Tổng tiền:</span>
                                            <div class="subtotal-amount fw-bold text-primary fs-5">
                                                {{ number_format($item['subtotal']) }} VNĐ
                                            </div>
                                        </div>
                                        
                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                onclick="removeCartItem({{ $item['id'] }}, '{{ $item['product']->name }}')">
                                            <i class="fas fa-trash me-1"></i>Xóa
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Nút làm trống giỏ hàng -->
                    <div class="cart-actions mt-4">
                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning" 
                                    onclick="return confirm('Bạn có chắc muốn làm trống giỏ hàng?')">
                                <i class="fas fa-trash-alt me-2"></i>Làm trống giỏ hàng
                            </button>
                        </form>
                    </div>
                </div>  
                
                <!-- Tổng quan giỏ hàng + Form đặt hàng -->
                <div class="col-lg-4">
                    <div class="cart-summary bg-white rounded-3 shadow-sm p-4 sticky-top" style="top: 2rem;">
                        <h4 class="cart-summary-title fw-bold mb-3">
                            <i class="fas fa-calculator text-primary me-2"></i>
                            Tổng Quan
                        </h4>

                        <!-- Chọn tất cả -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label fw-semibold" for="selectAll">Chọn tất cả</label>
                        </div> 
                        
                        <!-- Thống kê giỏ hàng -->
                        <div class="cart-summary-stats mb-4">
                            <div class="summary-stat d-flex justify-content-between mb-2">
                                <span class="text-muted">Số sản phẩm (trong giỏ):</span>
                                <span id="cart-total-items" class="fw-bold">{{ count($items) }}</span>
                            </div>
                            <div class="summary-stat d-flex justify-content-between mb-2">
                                <span class="text-muted">Tổng số lượng (trong giỏ):</span>
                                <span id="cart-total-quantity" class="fw-bold">{{ array_sum(array_column($items, 'quantity')) }}</span>
                            </div>
                        </div>
                        
                        <!-- Tổng tiền theo lựa chọn -->
                        <div class="cart-total mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="total-label fs-6 text-muted">Tổng tiền đã chọn:</span>
                                <span id="selected-count" class="badge bg-secondary">0 SP</span>
                            </div>
                            <div class="total-row d-flex justify-content-between align-items-center mt-2">
                                <span class="total-label fs-5">Thành tiền:</span>
                                <span id="selected-total" class="total-amount fw-bold text-primary fs-4">0 VNĐ</span>
                            </div>
                        </div>

                        <!-- Form đặt hàng: thu thập thông tin người nhận -->
                        <form id="orderForm" action="{{ route('orders.place') }}" method="POST" class="mt-3">
                            @csrf
                            @php
                                $savedAddresses = auth()->check() ? auth()->user()->addresses()->orderByDesc('is_default')->latest()->get() : collect();
                            @endphp
                            <div class="mb-3">
                                <label for="receiver_name" class="form-label">Họ và tên người nhận</label>
                                <input type="text" class="form-control" id="receiver_name" name="receiver_name" placeholder="Nhập họ và tên" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="VD: 09xx xxx xxx" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ giao hàng</label>
                                <div class="d-flex gap-2 mb-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#savedAddressesModal" {{ $savedAddresses->isEmpty() ? 'disabled' : '' }}>
                                        <i class="fas fa-address-book me-1"></i>Chọn từ địa chỉ đã lưu
                                    </button>
                                    @if(!$savedAddresses->isEmpty() && optional($savedAddresses->first())->is_default)
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="useDefaultAddress()">
                                            <i class="fas fa-check me-1"></i>Dùng địa chỉ mặc định
                                        </button>
                                    @endif
                                </div>
                                <textarea class="form-control" id="address" name="address" rows="2" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required></textarea>
                            </div>

                            <!-- Hình thức thanh toán -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Hình thức thanh toán</label>
                                <div class="payment-methods">
                                    <!-- COD -->
                                    <div class="payment-method-item mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="COD" checked>
                                        <label class="form-check-label payment-method-label" for="payment_cod">
                                            <div class="payment-method-content">
                                                <div class="payment-icon cod-icon">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </div>
                                                <div class="payment-details">
                                                    <span class="payment-name">Thanh toán khi nhận hàng (COD)</span>
                                                    <small class="payment-description text-muted">Trả tiền khi giao hàng</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <!-- MOMO Credit Card -->
                                    <div class="payment-method-item mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment_momo" value="MOMO">
                                        <label class="form-check-label payment-method-label" for="payment_momo">
                                            <div class="payment-method-content">
                                                <div class="payment-icon momo-icon">
                                                    <i class="fas fa-credit-card"></i>
                                                </div>
                                                <div class="payment-details">
                                                    <span class="payment-name">MOMO Credit Card</span>
                                                    <small class="payment-description text-muted">Thanh toán bằng thẻ tín dụng qua MOMO</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Nút đặt hàng -->
                            <button type="submit" id="placeOrderBtn" class="btn btn-primary btn-lg w-100 mb-3" disabled>
                                <i class="fas fa-credit-card me-2"></i>
                                Đặt Hàng Ngay
                            </button>
                        </form>

                        <!-- Modal chọn địa chỉ đã lưu -->
                        <div class="modal fade" id="savedAddressesModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fas fa-address-book me-2"></i>Chọn địa chỉ đã lưu</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if($savedAddresses->isEmpty())
                                            <div class="alert alert-info mb-0">Bạn chưa có địa chỉ nào. Hãy thêm tại mục Địa chỉ của tôi.</div>
                                        @else
                                            <div class="list-group">
                                                @foreach($savedAddresses as $addr)
                                                    @php
                                                        $full = trim(($addr->street_address ? $addr->street_address.', ' : '').$addr->ward_name.', '.$addr->district_name.', '.$addr->province_name.( $addr->postal_code ? ' '.$addr->postal_code : ''));
                                                    @endphp
                                                    <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start"
                                                        onclick='applySavedAddress(@json(["name"=>$addr->full_name,"phone"=>$addr->phone,"address"=>$full]))'
                                                    >
                                                        <div class="ms-2 me-auto">
                                                            <div class="fw-bold">{{ $addr->full_name }} - {{ $addr->phone }}</div>
                                                            <div class="text-muted">{{ $full }}</div>
                                                        </div>
                                                        @if($addr->is_default)
                                                            <span class="badge bg-success rounded-pill">Mặc định</span>
                                                        @endif
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Link tiếp tục mua sắm -->
                        <a href="{{ route('shop.home') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>
                            Tiếp Tục Mua Sắm
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Giỏ hàng trống -->
            <div class="empty-cart text-center py-5">
                <div class="empty-cart-icon mb-4">
                    <i class="fas fa-shopping-cart fa-5x text-muted"></i>
                </div>
                <h3 class="empty-cart-title fw-bold mb-3">Giỏ hàng của bạn đang trống</h3>
                <p class="empty-cart-description text-muted mb-4">
                    Hãy khám phá bộ sưu tập sản phẩm của chúng tôi và thêm những món đồ yêu thích vào giỏ hàng
                </p>
                <div class="empty-cart-actions">
                    <a href="{{ route('shop.home') }}" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Bắt Đầu Mua Sắm
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- CSS cho trang giỏ hàng -->
<style>
.cart-page {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 100vh;
}

.cart-title {
    font-size: 2.5rem;
    color: #1e293b;
}

.cart-item-card {
    transition: all 0.3s ease;
    border: none;
}

.cart-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.cart-item-image {
    height: 200px;
    overflow: hidden;
    border-radius: 10px 0 0 10px;
}

.cart-item-image img {
    transition: transform 0.3s ease;
}

.cart-item-card:hover .cart-item-image img {
    transform: scale(1.05);
}

.cart-item-title a:hover {
    color: #3b82f6 !important;
}

.quantity-controls {
    max-width: 150px;
}

.quantity-input {
    text-align: center;
    max-width: 60px;
}

.quantity-btn {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-summary {
    border: none;
}

.cart-summary-title {
    color: #1e293b;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 1rem;
}

.summary-stat {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.cart-total {
    border-top: 2px solid #e2e8f0;
    padding-top: 1rem;
}

.total-amount {
    color: #3b82f6;
}

.empty-cart-icon {
    opacity: 0.6;
}

.empty-cart-title {
    color: #1e293b;
}

.empty-cart-actions .btn {
    transition: all 0.3s ease;
}

.empty-cart-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Responsive */
@media (max-width: 768px) {
    .cart-title {
        font-size: 2rem;
    }
    
    .cart-item-image {
        height: 150px;
        border-radius: 10px 10px 0 0;
    }
    
    .cart-item-details {
        padding: 1rem !important;
    }
    
    .cart-item-actions {
        padding: 1rem !important;
        text-align: center !important;
    }
    
    .sticky-top {
        position: static !important;
        margin-top: 2rem;
    }
}

/* Animation cho loading */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #3b82f6;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Toast notifications */
#toast-container {
    font-family: inherit;
}

#toast-container .alert {
    margin-bottom: 10px;
    border: none;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    animation: slideInRight 0.3s ease-out;
}

#toast-container .alert-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

#toast-container .alert-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

#toast-container .alert-info {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

#toast-container .btn-close {
    filter: invert(1);
    opacity: 0.8;
}

#toast-container .btn-close:hover {
    opacity: 1;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>

<!-- CSS làm đẹp checkbox chọn hàng ở đầu dòng -->
<style>
.cart-search-bar {
    background: #fff;
    border-radius: 999px; /* pill */
    border: 1px solid #e2e8f0;
    padding: 8px 14px;
    box-shadow: 0 6px 18px rgba(2, 6, 23, 0.06);
    transition: box-shadow .2s ease, border-color .2s ease, transform .15s ease;
}

.cart-search-bar:focus-within {
    border-color: #60a5fa;
    box-shadow: 0 10px 26px rgba(37, 99, 235, 0.14);
    transform: translateY(-1px);
}

.cart-search-bar .search-icon {
    color: #64748b;
    margin-left: 6px;
    margin-right: 10px;
    font-size: 1rem;
}

.cart-search-bar .search-input {
    border: none;
    box-shadow: none;
    padding-left: 0;
    background: transparent;
}

.cart-search-bar .search-input::placeholder {
    color: #9aa6b2;
}

.cart-search-bar .search-input:focus {
    outline: none;
    box-shadow: none;
}

.cart-search-bar .clear-btn {
    color: #94a3b8;
    border-radius: 999px;
}

.cart-search-bar .clear-btn:hover {
    color: #475569;
    background: #f1f5f9;
}

.sticky-top.cart-summary {
    /* Hạ tầng z-index để không đè lên navbar (navbar thường có z-index cao hơn) */
    z-index: 1 !important;
    /* Đẩy xuống dưới nav cố định (tuỳ chiều cao header/nav của bạn) */
    top: 6rem !important;
}

.item-select-wrapper {
    min-width: 48px;
}

/* Ẩn checkbox mặc định và tạo style tuỳ chỉnh */
.pretty-checkbox {
    appearance: none;
    -webkit-appearance: none;
    width: 22px;
    height: 22px;
    border: 2px solid #94a3b8; /* slate-400 */
    border-radius: 6px;
    background-color: #fff;
    display: inline-block;
    position: relative;
    transition: all 0.2s ease;
    cursor: pointer;
}

.pretty-checkbox:hover {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); /* focus ring */
    border-color: #60a5fa; /* blue-400 */
}

.pretty-checkbox:checked {
    background-color: #3b82f6; /* blue-500 */
    border-color: #3b82f6;
}

/* Dấu tick */
.pretty-checkbox:checked::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 6px;
    width: 6px;
    height: 12px;
    border: solid #fff;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

/* Trạng thái focus để hỗ trợ accessibility */
.pretty-checkbox:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25);
}

/* Căn giữa checkbox theo chiều dọc trên mobile khi hàng cao */
@media (max-width: 768px) {
    .item-select-wrapper {
        padding: 0.75rem 0;
    }
}
</style>

<!-- CSS cho hình thức thanh toán -->
<style>
/* CSS cho hình thức thanh toán */
.payment-methods {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1rem;
    background: #f8fafc;
}

.payment-method-item {
    position: relative;
}

.payment-method-label {
    display: block;
    width: 100%;
    margin: 0;
    cursor: pointer;
    padding: 0.75rem;
    border-radius: 8px;
    transition: all 0.2s ease;
    border: 2px solid transparent;
}

.payment-method-label:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.payment-method-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.payment-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.cod-icon {
    background: linear-gradient(135deg, #10b981, #059669);
}

.momo-icon {
    background: linear-gradient(135deg, #ec4899, #be185d);
}

.payment-details {
    flex: 1;
}

.payment-name {
    display: block;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.25rem;
}

.payment-description {
    display: block;
    font-size: 0.875rem;
}

/* Style cho radio button */
.payment-method-item .form-check-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.payment-method-item .form-check-input:checked + .payment-method-label {
    background: #dbeafe;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.payment-method-item .form-check-input:checked + .payment-method-label .payment-icon {
    transform: scale(1.1);
}

/* Responsive cho hình thức thanh toán */
@media (max-width: 768px) {
    .payment-methods {
        padding: 0.75rem;
    }
    
    .payment-method-content {
        gap: 0.75rem;
    }
    
    .payment-icon {
        width: 40px;
        height: 40px;
        font-size: 1.25rem;
    }
    
    .payment-name {
        font-size: 0.9rem;
    }
    
    .payment-description {
        font-size: 0.8rem;
    }
}
</style>

<!-- JavaScript cho chức năng -->
<script>
function updateQuantity(itemId, change, isDirectInput = false) {
    let quantity;
    
    if (isDirectInput) {
        quantity = parseInt(change);
    } else {
        const input = document.querySelector(`[data-item-id="${itemId}"] .quantity-input`);
        const currentQuantity = parseInt(input.value);
        quantity = currentQuantity + parseInt(change);
    }
    
    // Kiểm tra giới hạn theo tồn kho
    const card = document.querySelector(`[data-item-id="${itemId}"]`);
    const maxStock = parseInt(card?.getAttribute('data-max')) || 99;
    const hint = card?.querySelector('.qty-hint');
    const incBtn = card?.querySelector('.quantity-btn[data-action="inc"]');
    const decBtn = card?.querySelector('.quantity-btn[data-action="dec"]');

    // Nếu đang tăng và sẽ vượt quá giới hạn, không cho phép
    if (change > 0 && quantity > maxStock) {
        quantity = maxStock;
        if (hint) hint.classList.remove('d-none');
        if (incBtn) { incBtn.disabled = true; incBtn.classList.add('disabled'); }
    } else {
        if (hint) hint.classList.add('d-none');
        if (incBtn) { incBtn.disabled = false; incBtn.classList.remove('disabled'); }
    }
    
    if (quantity < 1) quantity = 1;
    // Disable nút giảm khi về 1
    if (decBtn) decBtn.disabled = quantity <= 1;
    
    // Cập nhật giao diện
    const input = document.querySelector(`[data-item-id="${itemId}"] .quantity-input`);
    input.value = quantity;
    
    // Gửi request cập nhật
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('Không tìm thấy CSRF token');
        showToast('Lỗi bảo mật! Vui lòng tải lại trang.', 'error');
        return;
    }
    
    fetch(`/cart/update/${itemId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Cập nhật subtotal của sản phẩm
            const subtotalElement = document.querySelector(`[data-item-id="${itemId}"] .subtotal-amount`);
            if (subtotalElement) {
                subtotalElement.textContent = formatVND(data.subtotal);
            }
            
            // Cập nhật data-subtotal của checkbox để tính tổng tiền đã chọn
            const checkbox = document.querySelector(`[data-item-id="${itemId}"] .item-select`);
            if (checkbox) {
                checkbox.setAttribute('data-subtotal', data.subtotal);
                console.log(`Đã cập nhật data-subtotal cho checkbox ${itemId}:`, data.subtotal);
            } else {
                console.warn(`Không tìm thấy checkbox cho item ${itemId}`);
                // Thử tìm bằng cách khác
                const alternativeCheckbox = document.querySelector(`#select-${itemId}`);
                if (alternativeCheckbox) {
                    alternativeCheckbox.setAttribute('data-subtotal', data.subtotal);
                    console.log(`Đã cập nhật data-subtotal cho checkbox ${itemId} bằng ID:`, data.subtotal);
                }
            }
            
            // Cập nhật tổng quan giỏ hàng
            if (data.cartSummary) {
                updateCartSummary(data.cartSummary);
            }
            
            // Cập nhật tổng tiền đã chọn nếu sản phẩm này đang được chọn
            updateSelectedSummary();
            
            // Hiển thị thông báo thành công
            showToast('Cập nhật số lượng thành công!', 'success');
        } else {
            showToast('Có lỗi xảy ra khi cập nhật số lượng!', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra khi cập nhật số lượng!', 'error');
    });
}

// Helper: định dạng VND
function formatVND(number) {
    try {
        return new Intl.NumberFormat('vi-VN').format(number) + ' VNĐ';
    } catch (e) {
        // fallback đơn giản
        return (number || 0).toLocaleString('vi-VN') + ' VNĐ';
    }
}

// Cập nhật tổng tiền và số lượng theo lựa chọn
function updateSelectedSummary() {
    const checkboxes = document.querySelectorAll('.item-select');
    let total = 0;
    let count = 0;

    checkboxes.forEach(cb => {
        if (cb.checked) {
            const subtotal = parseInt(cb.getAttribute('data-subtotal')) || 0;
            total += subtotal;
            count += 1;
        }
    });

    const selectedCountEl = document.getElementById('selected-count');
    const selectedTotalEl = document.getElementById('selected-total');
    const placeOrderBtn = document.getElementById('placeOrderBtn');

    if (selectedCountEl) selectedCountEl.textContent = `${count} SP`;
    if (selectedTotalEl) selectedTotalEl.textContent = formatVND(total);
    if (placeOrderBtn) placeOrderBtn.disabled = count === 0;
}

// Lọc sản phẩm trong giỏ theo tên (client-side)
function filterCartItems(keyword) {
    const container = document.getElementById('cartItemsContainer');
    if (!container) return;
    const q = (keyword || '').toLowerCase().trim();
    const cards = container.querySelectorAll('.cart-item-card');
    cards.forEach(card => {
        const titleEl = card.querySelector('.cart-item-title');
        const name = (titleEl?.innerText || '').toLowerCase();
        card.style.display = name.includes(q) ? '' : 'none';
    });
}

// Đồng bộ "Chọn tất cả"
function bindSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.item-select');
    if (!selectAll) return;

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
        updateSelectedSummary();
    });

    // Khi từng checkbox thay đổi thì cập nhật "chọn tất cả"
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const allChecked = Array.from(checkboxes).every(x => x.checked);
            selectAll.checked = allChecked;
            updateSelectedSummary();
        });
    });
}

// Trước khi submit form, gom các id sản phẩm đã chọn vào form dưới dạng input hidden
function bindOrderFormSubmit() {
    const form = document.getElementById('orderForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        // Nếu form HTML5 không hợp lệ => chặn submit và hiển thị lỗi
        if (!form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
            return;
        }
        // Xoá inputs items[] cũ (nếu có) để tránh trùng
        const oldHidden = form.querySelectorAll('input[name="items[]"]');
        oldHidden.forEach(n => n.remove());

        const selected = document.querySelectorAll('.item-select:checked');
        if (selected.length === 0) {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất một sản phẩm để đặt hàng!');
            // Nếu trước đó nút đã bị bật loading/disabled bởi handler click, thì khôi phục lại
            const submitBtn = document.getElementById('placeOrderBtn');
            if (submitBtn) {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }
            return;
        }

        // Tạo input hidden cho từng cart_item_id
        selected.forEach(cb => {
            const id = cb.getAttribute('data-cart-item-id');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[]';
            input.value = id;
            form.appendChild(input);
        });

        // Dữ liệu hợp lệ, bật loading + disable để tránh double submit
        const submitBtn = document.getElementById('placeOrderBtn');
        if (submitBtn) {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        }

        // Kiểm tra hình thức thanh toán
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!selectedPaymentMethod) {
            e.preventDefault();
            showToast('Vui lòng chọn hình thức thanh toán!', 'error');
            // Khôi phục trạng thái nút
            if (submitBtn) {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }
            return;
        }

        // Đảm bảo payment_method được gửi đi
        console.log('Selected payment method:', selectedPaymentMethod.value);
        
        // Debug: Log tất cả form data trước khi submit
        const formData = new FormData(form);
        console.log('Form data before submit:');
        for (let [key, value] of formData.entries()) {
            console.log(key, ':', value);
        }

        // Xử lý thanh toán MOMO
        if (selectedPaymentMethod.value === 'MOMO') {
            e.preventDefault();
            handleMOMOPayment(selected);
            return;
        }
        
        // Đối với COD, cho phép form submit bình thường
        console.log('Proceeding with COD payment...');
    });
}
// Thêm loading state cho các nút submit (xóa, clear, đặt hàng)
document.addEventListener('DOMContentLoaded', function() {
    // Đưa modal chọn địa chỉ ra ngoài body để tránh lỗi stacking context (xám màn hình)
    const savedAddrModal = document.getElementById('savedAddressesModal');
    if (savedAddrModal && savedAddrModal.parentElement !== document.body) {
        document.body.appendChild(savedAddrModal);
    }
    // Loading cho các form nhỏ (xóa, clear) - không áp dụng cho nút đặt hàng
    const smallFormButtons = document.querySelectorAll('form:not(#orderForm) button[type="submit"]');
    smallFormButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Chỉ áp dụng loading cho form clear (không áp dụng cho form xóa từng sản phẩm)
            if (this.closest('form').action.includes('cart/clear')) {
                this.classList.add('loading');
                this.disabled = true;
            }
            // Form xóa từng sản phẩm sẽ redirect nên không cần loading state
        });
    });

    // Gắn handler cho checkbox và form đặt hàng
    bindSelectAll();

    // Bật tắt tổng tiền ban đầu
    updateSelectedSummary();

    // Gắn submit handler để đẩy items[] đã chọn
    bindOrderFormSubmit();

    // Xử lý thay đổi hình thức thanh toán
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            // Cập nhật giao diện khi chọn hình thức thanh toán
            updatePaymentMethodUI(this.value);
            
            // Hiển thị thông báo tương ứng
            if (this.value === 'COD') {
                showToast('Bạn đã chọn thanh toán khi nhận hàng (COD)', 'info');
            } else if (this.value === 'MOMO') {
                showToast('Bạn đã chọn thanh toán qua MOMO Credit Card', 'info');
            }
        });
    });
});

// Điền nhanh theo địa chỉ mặc định đầu tiên (nếu có)
function useDefaultAddress() {
    const first = document.querySelector('#savedAddressesModal .list-group .list-group-item');
    if (first) first.click();
}

// Áp địa chỉ đã lưu vào form đặt hàng
function applySavedAddress(addr) {
    const nameEl = document.getElementById('receiver_name');
    const phoneEl = document.getElementById('phone');
    const addressEl = document.getElementById('address');
    if (nameEl) nameEl.value = addr.name || '';
    if (phoneEl) phoneEl.value = addr.phone || '';
    if (addressEl) addressEl.value = addr.address || '';

    // đóng modal
    const modalEl = document.getElementById('savedAddressesModal');
    if (modalEl && window.bootstrap && typeof bootstrap.Modal !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    } else if (modalEl) {
        // Fallback: tự ẩn modal và backdrop nếu bootstrap không sẵn sàng
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('padding-right');
    }

    showToast('Đã áp dụng địa chỉ đã lưu', 'success');
}

// Cập nhật giao diện hình thức thanh toán
function updatePaymentMethodUI(selectedMethod) {
    // Reset tất cả payment method items
    document.querySelectorAll('.payment-method-item').forEach(item => {
        item.classList.remove('selected');
    });
    
    // Thêm class selected cho item được chọn
    const selectedItem = document.querySelector(`input[value="${selectedMethod}"]`).closest('.payment-method-item');
    if (selectedItem) {
        selectedItem.classList.add('selected');
    }
}

// Hàm này đã được định nghĩa ở trên, không cần định nghĩa lại

// Cập nhật tổng quan giỏ hàng (số sản phẩm, tổng số lượng)
function updateCartSummary(summary) {
    // Cập nhật số sản phẩm trong giỏ
    const totalItemsElement = document.getElementById('cart-total-items');
    if (totalItemsElement) {
        totalItemsElement.textContent = summary.totalItems;
    }
    
    // Cập nhật tổng số lượng trong giỏ
    const totalQuantityElement = document.getElementById('cart-total-quantity');
    if (totalQuantityElement) {
        totalQuantityElement.textContent = summary.totalQuantity;
    }
}

// Xóa sản phẩm khỏi giỏ hàng bằng AJAX
function removeCartItem(itemId, productName) {
    if (!confirm(`Bạn có chắc muốn xóa sản phẩm "${productName}" khỏi giỏ hàng?`)) {
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('Không tìm thấy CSRF token');
        showToast('Lỗi bảo mật! Vui lòng tải lại trang.', 'error');
        return;
    }
    
    // Tìm cart item element để xóa
    const cartItemElement = document.querySelector(`[data-item-id="${itemId}"]`);
    if (!cartItemElement) {
        showToast('Không tìm thấy sản phẩm để xóa!', 'error');
        return;
    }
    
    // Gửi request xóa
    const formData = new FormData();
    formData.append('_method', 'DELETE');
    
    fetch(`/cart/${itemId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Xóa element khỏi DOM
            cartItemElement.remove();
            
            // Cập nhật tổng quan giỏ hàng
            if (data.cartSummary) {
                updateCartSummary(data.cartSummary);
            }
            
            // Cập nhật tổng tiền đã chọn
            updateSelectedSummary();
            
            // Hiển thị thông báo thành công
            showToast('Đã xóa sản phẩm khỏi giỏ hàng!', 'success');
            
            // Kiểm tra nếu giỏ hàng trống thì reload trang để hiển thị giao diện giỏ hàng trống
            if (data.cartSummary && data.cartSummary.totalItems === 0) {
                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
        } else {
            showToast('Có lỗi xảy ra khi xóa sản phẩm!', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra khi xóa sản phẩm!', 'error');
    });
}

// Hiển thị thông báo toast
function showToast(message, type = 'info') {
    // Tạo toast element nếu chưa có
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
        `;
        document.body.appendChild(toastContainer);
    }
    
    // Tạo toast message
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show`;
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Thêm vào container
    toastContainer.appendChild(toast);
    
    // Tự động ẩn sau 3 giây
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 3000);
}

// Xử lý thanh toán MOMO - Phiên bản mới KHÔNG tạo đơn hàng trước
function handleMOMOPayment(selectedItems) {
    console.log('Starting MOMO payment process...');
    console.log('Selected items:', selectedItems);
    
    const submitBtn = document.getElementById('placeOrderBtn');
    if (submitBtn) {
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
    }

    // Thu thập dữ liệu đơn hàng (chưa tạo đơn hàng)
    const orderData = {
        items: [],
        receiver_name: document.querySelector('input[name="receiver_name"]').value,
        phone: document.querySelector('input[name="phone"]').value,
        address: document.querySelector('textarea[name="address"]').value,
        payment_method: 'MOMO'
        // Credit Card không cần bank_code
    };

    // Thu thập các sản phẩm được chọn
    selectedItems.forEach(cb => {
        const cartItemId = cb.getAttribute('data-cart-item-id');
        orderData.items.push(cartItemId);
    });

    console.log('Order data:', orderData);

    // Gọi API khởi tạo thanh toán MOMO trực tiếp (không tạo đơn hàng trước)
    fetch('/payment/momo/init-direct', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify(orderData)
    })
    .then(response => {
        console.log('MOMO init response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('MOMO init response data:', data);
        if (data.success && data.pay_url) {
            // Chuyển hướng đến trang thanh toán MOMO
            console.log('Redirecting to MOMO payment page...');
            window.location.href = data.pay_url;
        } else {
            throw new Error(data.message || 'Không thể khởi tạo thanh toán MOMO');
        }
    })
    .catch(error => {
        console.error('MOMO Payment Error:', error);
        showToast('Có lỗi xảy ra khi xử lý thanh toán: ' + error.message, 'error');
        
        // Khôi phục trạng thái nút
        if (submitBtn) {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
        }
    });
}
</script>
@endsection
