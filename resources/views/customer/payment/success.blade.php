@extends('layouts.app')

@section('title', 'Kết quả thanh toán')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @php
                $paymentSuccess = session('payment_success', false); // Mặc định là false, chỉ true khi MOMO trả về thành công
                $paymentMessage = session('payment_message', 'Không có thông tin thanh toán');
            @endphp

            @if($paymentSuccess)
                <!-- Header thành công -->
                <div class="card border-success mb-4">
                    <div class="card-header bg-success text-white text-center">
                        <h4 class="mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            Thanh toán thành công!
                        </h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="text-success mb-3">Cảm ơn bạn đã mua hàng!</h5>
                        <p class="text-muted">{{ $paymentMessage }}</p>
                        <p class="text-muted">Đơn hàng của bạn đã được xác nhận và sẽ được xử lý trong thời gian sớm nhất.</p>
                    </div>
                </div>
            @else
                <!-- Header thất bại -->
                <div class="card border-danger mb-4">
                    <div class="card-header bg-danger text-white text-center">
                        <h4 class="mb-0">
                            <i class="fas fa-times-circle me-2"></i>
                            Thanh toán thất bại
                        </h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="text-danger mb-3">Thanh toán không thành công</h5>
                        <h5 class="text-danger mb-3">Tạo đơn hàng không thành công</h5>
                        <p class="text-muted">{{ $paymentMessage }}</p>
                        <p class="text-muted">Vui lòng thử lại hoặc liên hệ hỗ trợ nếu cần thiết.</p>
                    </div>
                </div>
            @endif

            <!-- Thông tin đơn hàng - chỉ hiển thị khi thanh toán thành công -->
            @if($paymentSuccess && $order)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Thông tin đơn hàng #{{ $order->id }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Mã đơn hàng:</strong> #{{ $order->id }}</p>
                            <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge bg-success">{{ $order->status_label ?? 'Đang xử lý' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tổng tiền:</strong> 
                                <span class="text-success fw-bold">{{ number_format($order->total, 0, ',', '.') }} VNĐ</span>
                            </p>
                            <p><strong>Người nhận:</strong> {{ $order->receiver_name }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $order->phone }}</p>
                        </div>
                    </div>
                    
                    <!-- Địa chỉ giao hàng -->
                    <div class="mt-3">
                        <p><strong>Địa chỉ giao hàng:</strong></p>
                        <p class="text-muted">{{ $order->address }}</p>
                    </div>
                </div>
            </div>

            <!-- Chi tiết sản phẩm - chỉ hiển thị khi thanh toán thành công -->
            @if($paymentSuccess && $order)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-box me-2"></i>
                        Sản phẩm đã đặt
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->items && $order->items->count() > 0)
                        @foreach($order->items as $item)
                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                @if($item->product && $item->product->image)
                                    <img src="{{ $item->product->image }}" 
                                         alt="{{ $item->product->name }}" 
                                         class="img-fluid rounded">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="height: 80px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-1">{{ $item->product->name ?? 'Sản phẩm không tồn tại' }}</h6>
                                <small class="text-muted">Số lượng: {{ $item->qty }}</small>
                            </div>
                            <div class="col-md-4 text-end">
                                <strong>{{ number_format($item->subtotal, 0, ',', '.') }} VNĐ</strong>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted">Không có sản phẩm nào trong đơn hàng.</p>
                    @endif
                </div>
            </div>

            <!-- Thông tin thanh toán - chỉ hiển thị khi thanh toán thành công -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Thông tin thanh toán
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Phương thức thanh toán:</strong></p>
                            <div class="d-flex align-items-center">
                                <img src="https://developers.momo.vn/img/logo-momo.png" 
                                     alt="MOMO" 
                                     style="height: 30px;" 
                                     class="me-2">
                                <span class="fw-bold">MOMO ATM</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Trạng thái thanh toán:</strong></p>
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-check me-1"></i>
                                Đã thanh toán
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endif

            @if($paymentSuccess)
                <!-- Hướng dẫn tiếp theo - chỉ hiển thị khi thanh toán thành công -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Bước tiếp theo
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-check"></i>
                                </div>
                                <h6>1. Thanh toán</h6>
                                <small class="text-muted">Hoàn tất</small>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-box"></i>
                                </div>
                                <h6>2. Đóng gói</h6>
                                <small class="text-muted">Đang chuẩn bị</small>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <h6>3. Giao hàng</h6>
                                <small class="text-muted">Chờ xử lý</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Nút hành động -->
            <div class="text-center">
                @if($paymentSuccess)
                    <a href="{{ route('orders.index') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-list me-2"></i>
                        Xem đơn hàng của tôi
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-home me-2"></i>
                        Về trang chủ
                    </a>
                @else
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Tiếp tục mua sắm
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-list me-2"></i>
                        Xem đơn hàng của tôi
                    </a>
                @endif
            </div>

            <!-- Thông tin liên hệ -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-3">Cần hỗ trợ?</h6>
                    <p class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        Hotline: <strong>1900-xxxx</strong>
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-2"></i>
                        Email: <strong>support@furniture-shop.com</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hiển thị thông báo phù hợp dựa trên kết quả thanh toán
    if (typeof toastr !== 'undefined') {
        @if($paymentSuccess)
            toastr.success('{{ $paymentMessage }}');
        @else
            toastr.error('{{ $paymentMessage }}');
        @endif
    }
    
    // Tự động scroll lên đầu trang
    window.scrollTo(0, 0);
});
</script>
@endsection
