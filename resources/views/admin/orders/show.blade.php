@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Đơn hàng #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    @php
        $statusLabel = [
            'pending' => 'Chờ thanh toán',
            'shipping' => 'Chờ vận chuyển',
            'delivered' => 'Đã giao',
            'cancelled' => 'Hủy đơn',
        ];
        $badge = match($order->status) {
            'pending' => 'warning',
            'shipping' => 'info',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
        $canUpdate = !in_array($order->status, ['delivered','cancelled'], true);
    @endphp

    <div class="row g-4">
        <!-- Thông tin đơn hàng -->
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Thông tin đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                    <i class="fas fa-user text-white fa-lg"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Khách hàng</label>
                            <div class="fw-semibold">{{ $order->user?->name ?? 'N/A' }}</div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Người nhận</label>
                            <div class="fw-semibold">{{ $order->receiver_name ?? 'N/A' }}</div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Điện thoại</label>
                            <div class="fw-semibold">{{ $order->phone ?? 'N/A' }}</div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Tổng tiền</label>
                            <div class="fw-bold text-primary fs-5">{{ number_format($order->total, 0, ',', '.') }} VNĐ</div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label text-muted small">Địa chỉ</label>
                            <div class="fw-semibold">{{ $order->address ?? 'N/A' }}</div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Trạng thái</label>
                            <div>
                                <span class="badge bg-{{ $badge }} px-3 py-2 fs-6">
                                    {{ $statusLabel[$order->status] ?? strtoupper($order->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Ngày tạo</label>
                            <div class="fw-semibold">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin thanh toán -->
        <div class="col-lg-7">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-credit-card me-2"></i>Thông tin thanh toán
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label text-muted small">Hình thức thanh toán</label>
                            <div>
                                <span class="badge bg-info px-3 py-2 fs-6">
                                    {{ $order->payment_method_label }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <label class="form-label text-muted small">Trạng thái thanh toán</label>
                            <div>
                                <span class="badge bg-{{ $order->payment_status_badge_class }} px-3 py-2 fs-6">
                                    {{ $order->payment_status_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Form cập nhật thông tin thanh toán -->
                    <form method="post" action="{{ route('admin.orders.updatePayment', $order->id) }}" class="border-top pt-3">
                        @csrf
                        @method('PATCH')
                        
                        <h6 class="mb-3">Cập nhật thông tin thanh toán</h6>
                        
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Hình thức thanh toán</label>
                                <select name="payment_method" class="form-select" required>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method }}" {{ $order->payment_method === $method ? 'selected' : '' }}>
                                            @switch($method)
                                                @case('COD')
                                                    Tiền mặt (COD)
                                                    @break
                                                @case('MOMO')
                                                    Ví điện tử MoMo
                                                    @break
                                                @case('VNPAY')
                                                    Ngân hàng (VNPay)
                                                    @break
                                                @default
                                                    {{ $method }}
                                            @endswitch
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-6">
                                <label class="form-label">Trạng thái thanh toán</label>
                                <select name="payment_status" class="form-select" required>
                                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Thanh toán thất bại</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <button class="btn btn-success w-100" type="submit">
                                    <i class="fas fa-save me-2"></i>Cập nhật thanh toán
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Cập nhật trạng thái đơn hàng -->
    @if($canUpdate)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Cập nhật trạng thái đơn hàng
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="d-flex align-items-center gap-3">
                        @csrf
                        @method('PATCH')
                        
                        <div class="flex-grow-1">
                            <select name="status" class="form-select" style="max-width: 300px;" required>
                                @foreach($availableStatuses as $s)
                                    <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                                        {{ $statusLabel[$s] ?? ucfirst($s) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <button class="btn btn-warning px-4" type="submit">
                            <i class="fas fa-save me-2"></i>Cập nhật trạng thái
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Đơn hàng đã ở trạng thái "{{ $statusLabel[$order->status] ?? $order->status }}", không thể cập nhật thêm.
            </div>
        </div>
    </div>
    @endif

    <!-- Danh sách sản phẩm -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-box me-2"></i>Danh sách sản phẩm
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->items && $order->items->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Sản phẩm</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th class="text-end">Số lượng</th>
                                        <th class="text-end">Tạm tính</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($order->items as $i)
                                    <tr>
                                        <td class="fw-bold">{{ $i->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <!-- Hiển thị ảnh sản phẩm -->
                                                @if($i->product && $i->product->image)
                                                    <div class="product-image me-3" style="width: 60px; height: 60px; border-radius: 8px; overflow: hidden; border: 1px solid #e9ecef;">
                                                        <img src="{{ $i->product->image }}" 
                                                             alt="{{ $i->product->name }}" 
                                                             class="w-100 h-100 object-fit-cover"
                                                             onerror="this.onerror=null; this.src='{{ asset('images/placeholder-product.png') }}'; this.classList.add('placeholder-image');">
                                                    </div>
                                                @else
                                                    <!-- Placeholder khi không có ảnh -->
                                                    <div class="product-image-placeholder me-3 d-flex align-items-center justify-content-center bg-light" style="width: 60px; height: 60px; border-radius: 8px; border: 1px solid #e9ecef;">
                                                        <i class="fas fa-image text-muted fa-lg"></i>
                                                    </div>
                                                @endif
                                                
                                                <div class="product-info">
                                                    <div class="fw-semibold text-dark mb-1">
                                                        {{ $i->product?->name ?? 'Sản phẩm không tồn tại' }}
                                                    </div>
                                                    <div class="text-muted small">
                                                        <span class="me-3">ID: {{ $i->product_id ?? 'N/A' }}</span>
                                                        @if($i->product && $i->product->category)
                                                            <span class="badge bg-secondary">{{ $i->product->category->name }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end fw-semibold text-primary">{{ number_format($i->price, 0, ',', '.') }} VNĐ</td>
                                        <td class="text-end">
                                            <span class="badge bg-info px-3 py-2">{{ $i->qty }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-primary fs-6">{{ number_format($i->subtotal, 0, ',', '.') }} VNĐ</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Tổng cộng -->
                        <div class="border-top pt-3 mt-3">
                            <div class="d-flex justify-content-end">
                                <div class="text-end">
                                    <div class="text-muted small">Tổng cộng:</div>
                                    <div class="fw-bold text-primary fs-4">{{ number_format($order->total, 0, ',', '.') }} VNĐ</div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                <div>Không có sản phẩm nào trong đơn hàng này.</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS tùy chỉnh -->
<style>
.card {
    border: none;
    border-radius: 15px;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
    border: none;
}

.avatar-lg {
    width: 48px;
    height: 48px;
}

.avatar-sm {
    width: 32px;
    height: 32px;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd !important;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25) !important;
}

.btn {
    border-radius: 25px;
    font-weight: 500;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    padding: 15px 12px;
}

.table td {
    padding: 15px 12px;
    vertical-align: middle;
}

/* CSS cho ảnh sản phẩm */
.product-image img {
    transition: transform 0.2s ease;
}

.product-image:hover img {
    transform: scale(1.05);
}

.placeholder-image {
    opacity: 0.5;
}

.product-image-placeholder {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* CSS cho thông tin sản phẩm */
.product-info {
    min-width: 200px;
}

/* CSS cho bảng */
.table tbody tr:hover {
    background-color: #f8f9fa;
}

/* CSS cho badge số lượng */
.badge.bg-info {
    background-color: #17a2b8 !important;
    color: white !important;
}

/* CSS cho tổng cộng */
.border-top {
    border-color: #e9ecef !important;
}
</style>
@endsection