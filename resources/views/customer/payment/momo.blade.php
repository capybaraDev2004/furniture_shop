@extends('layouts.app')

@section('title', 'Thanh toán MOMO - Đơn hàng #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Thanh toán MOMO - Đơn hàng #{{ $order->id }}
                    </h4>
                </div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Thông tin đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Mã đơn hàng:</strong> #{{ $order->id }}</p>
                            <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge bg-warning">{{ $order->status_label ?? 'Chờ thanh toán' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tổng tiền:</strong> 
                                <span class="text-primary fw-bold fs-5">{{ number_format($order->total, 0, ',', '.') }} VNĐ</span>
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

            <!-- Chi tiết sản phẩm -->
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

            <!-- Form thanh toán -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Thanh toán với MOMO
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('payment.momo.payment') }}" method="POST" id="momo-payment-form">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="total_momo" value="{{ $order->total }}">
                        
                        <div class="text-center mb-4">
                            <img src="https://developers.momo.vn/img/logo-momo.png" 
                                 alt="MOMO" 
                                 style="height: 60px;" 
                                 class="mb-3">
                            <h5>Thanh toán qua MOMO ATM</h5>
                            <p class="text-muted">Sử dụng thẻ ATM để thanh toán nhanh chóng và an toàn</p>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Thông tin quan trọng:</h6>
                            <ul class="mb-0">
                                <li>Bạn sẽ được chuyển hướng đến trang thanh toán MOMO</li>
                                <li>Vui lòng không đóng trình duyệt trong quá trình thanh toán</li>
                                <li>Sau khi thanh toán thành công, bạn sẽ được chuyển về trang xác nhận</li>
                            </ul>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg me-3" id="pay-button">
                                <i class="fas fa-credit-card me-2"></i>
                                Thanh toán {{ number_format($order->total, 0, ',', '.') }} VNĐ
                            </button>
                            
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>
                                Quay lại
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hướng dẫn thanh toán -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle me-2"></i>
                        Hướng dẫn thanh toán
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">1</span>
                            </div>
                            <h6>Nhấn thanh toán</h6>
                            <small class="text-muted">Chuyển đến MOMO</small>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">2</span>
                            </div>
                            <h6>Nhập thông tin</h6>
                            <small class="text-muted">Thẻ ATM của bạn</small>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 50px; height: 50px;">
                                <span class="fw-bold">3</span>
                            </div>
                            <h6>Xác nhận</h6>
                            <small class="text-muted">Hoàn tất thanh toán</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="position-fixed top-0 start-0 w-100 h-100 d-none" 
     style="background: rgba(0,0,0,0.5); z-index: 9999;">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="text-center text-white">
            <div class="spinner-border mb-3" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5>Đang chuyển hướng đến MOMO...</h5>
            <p>Vui lòng chờ trong giây lát</p>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hiển thị loading khi click thanh toán
    const payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Hiển thị loading overlay
            document.getElementById('loading-overlay').classList.remove('d-none');
            
            // Submit form sau 1 giây
            setTimeout(() => {
                document.getElementById('momo-payment-form').submit();
            }, 1000);
        });
    }
});
</script>
@endsection
