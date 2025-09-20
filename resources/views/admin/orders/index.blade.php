@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Đơn hàng</h2>
    </div>

    <!-- Form tìm kiếm và bộ lọc - đặt trên bảng -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form class="row g-3 align-items-end" method="get" action="">
                @php
                    // Map hiển thị tên tiếng Việt
                    $statusLabel = [
                        'pending' => 'Chờ thanh toán',
                        'processing' => 'Đang xử lý',
                        'shipping' => 'Chờ vận chuyển',
                        'delivered' => 'Đã giao',
                        'cancelled' => 'Hủy đơn',
                    ];
                @endphp
                
                <!-- Ô tìm kiếm -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted mb-2">
                        <i class="fas fa-search me-2"></i>Tìm kiếm
                    </label>
                    <div class="position-relative">
                        <input type="text"
                               name="q"
                               value="{{ $q ?? request('q') }}"
                               class="form-control search-input"
                               placeholder="Tìm theo ID/Người nhận/Điện thoại...">
                    </div>
                </div>
                
                <!-- Dropdown trạng thái -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted mb-2">
                        <i class="fas fa-filter me-2"></i>Trạng thái
                    </label>
                    <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        @foreach($availableStatuses as $s)
                            <option value="{{ $s }}" {{ ($status === $s) ? 'selected' : '' }}>
                                {{ $statusLabel[$s] ?? ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Dropdown trạng thái thanh toán -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted mb-2">
                        <i class="fas fa-credit-card me-2"></i>Trạng thái TT
                    </label>
                    <select name="payment_status" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="">Tất cả</option>
                        <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Thất bại</option>
                    </select>
                </div>
                
                <!-- Nút tìm kiếm -->
                <div class="col-md-2">
                    <button class="btn btn-primary w-100 search-btn" type="submit">
                        <i class="fas fa-search me-2"></i>Tìm kiếm
                    </button>
                </div>
                
                <!-- Nút xóa lọc -->
                <div class="col-md-1">
                    @if(request('status') || request('q') || request('payment_status'))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100 clear-filter-btn">
                            <i class="fas fa-times me-2"></i>Xóa lọc
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Hiển thị thông tin tìm kiếm hiện tại -->
    @if(request('status') || request('q') || request('payment_status'))
        <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-info-circle me-3 fs-4"></i>
            <div>
                <strong>Đang tìm kiếm với tiêu chí:</strong>
                <div class="mt-2">
                    @if(request('q'))
                        <span class="badge bg-primary me-2">
                            <i class="fas fa-search me-1"></i>
                            Từ khóa: "{{ request('q') }}"
                        </span>
                    @endif
                    
                    @if(request('status'))
                        <span class="badge bg-info me-2">
                            <i class="fas fa-filter me-1"></i>
                            Trạng thái: {{ $statusLabel[request('status')] ?? ucfirst(request('status')) }}
                        </span>
                    @endif
                    
                    @if(request('payment_status'))
                        @php
                            $paymentStatusLabels = [
                                'pending' => 'Chờ thanh toán',
                                'paid' => 'Đã thanh toán',
                                'failed' => 'Thất bại'
                            ];
                        @endphp
                        <span class="badge bg-warning me-2">
                            <i class="fas fa-credit-card me-1"></i>
                            TT: {{ $paymentStatusLabels[request('payment_status')] ?? request('payment_status') }}
                        </span>
                    @endif
                    
                    <span class="badge bg-secondary">
                        <i class="fas fa-list me-1"></i>
                        Kết quả: {{ $orders->total() }} đơn hàng
                    </span>
                </div>
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Khách hàng</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hình thức TT</th>
                        <th class="text-center">Đã thanh toán</th>
                        <th class="text-end">Ngày tạo</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($orders as $o)
                    @php
                        $badge = match($o->status) {
                            'pending' => 'warning',
                            'processing' => 'primary',
                            'shipping' => 'info',
                            'delivered' => 'success',
                            'cancelled' => 'danger',
                            default => 'secondary'
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold">#{{ $o->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $o->user?->name ?? 'Không có' }}</div>
                                    <small class="text-muted">{{ $o->receiver_name ?? 'Không có' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-semibold text-primary text-end">{{ number_format($o->total, 0, ',', '.') }} VNĐ</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $badge }} px-3 py-2">{{ $statusLabel[$o->status] ?? strtoupper($o->status) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info px-3 py-2">{{ $o->payment_method_label }}</span>
                        </td>
                        <td class="text-center">
                            <!-- Dropdown cập nhật trạng thái thanh toán nhanh -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-{{ $o->payment_status_badge_class }} dropdown-toggle" 
                                        type="button" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false"
                                        style="min-width: 120px;">
                                    {{ $o->payment_status_label }}
                                </button>
                                <ul class="dropdown-menu">
                                    @if($o->payment_status !== 'pending')
                                        <li>
                                            <a class="dropdown-item" href="#" 
                                               onclick="capNhatTrangThaiThanhToan({{ $o->id }}, 'pending'); return false;">
                                                <i class="fas fa-clock me-2 text-warning"></i>Chờ thanh toán
                                            </a>
                                        </li>
                                    @endif
                                    @if($o->payment_status !== 'paid')
                                        <li>
                                            <a class="dropdown-item" href="#" 
                                               onclick="capNhatTrangThaiThanhToan({{ $o->id }}, 'paid'); return false;">
                                                <i class="fas fa-check-circle me-2 text-success"></i>Đã thanh toán
                                            </a>
                                        </li>
                                    @endif
                                    @if($o->payment_status !== 'failed')
                                        <li>
                                            <a class="dropdown-item" href="#" 
                                               onclick="capNhatTrangThaiThanhToan({{ $o->id }}, 'failed'); return false;">
                                                <i class="fas fa-times-circle me-2 text-danger"></i>Thất bại
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                        <td class="text-end text-muted">{{ $o->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $o->id) }}" style="border-radius: 20px;">
                                <i class="fas fa-eye me-1"></i>Chi tiết
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <div>Chưa có đơn hàng nào.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Phân trang với CSS đẹp -->
        <div class="card-footer bg-white border-top-0">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Hiển thị thông tin phân trang -->
                <div class="text-muted">
                    Hiển thị {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} 
                    trong tổng số {{ $orders->total() }} đơn hàng
                </div>
                
                <!-- Điều chỉnh số lượng hiển thị -->
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted me-2">Hiển thị:</span>
                    <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='{{ request()->url() }}?per_page=' + this.value + '&{{ http_build_query(request()->except('per_page')) }}'">
                        <option value="12" {{ request('per_page', 12) == 12 ? 'selected' : '' }}>12</option>
                        <option value="25" {{ request('per_page', 12) == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page', 12) == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page', 12) == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
            
            <!-- Phân trang -->
            <div class="d-flex justify-content-center mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

<!-- CSS tùy chỉnh cho form tìm kiếm và bộ lọc -->
<style>
/* CSS cho dropdown trạng thái thanh toán */
.dropdown-toggle {
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.dropdown-toggle:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.dropdown-menu {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    padding: 8px 0;
}

.dropdown-item {
    padding: 10px 16px;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #495057;
    transform: translateX(4px);
}

.dropdown-item i {
    width: 16px;
}

/* Responsive cho bảng */
@media (max-width: 992px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .dropdown-toggle {
        min-width: 100px;
        font-size: 0.7rem;
    }
    
    .btn-sm {
        font-size: 0.7rem;
        padding: 4px 8px;
    }
}

@media (max-width: 768px) {
    .dropdown-toggle {
        min-width: 80px;
        font-size: 0.65rem;
        padding: 4px 8px;
    }
    
    .table th, .table td {
        padding: 8px 6px;
        font-size: 0.8rem;
    }
    
    .badge {
        font-size: 0.65rem;
        padding: 4px 8px;
    }
}

/* CSS cải thiện cho form tìm kiếm */
.search-input, .filter-select {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 14px;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
}

.search-input:focus, .filter-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    background-color: white;
    outline: none;
}

.search-input::placeholder {
    color: #adb5bd;
    font-style: italic;
}

/* CSS cho nút tìm kiếm */
.search-btn {
    border-radius: 12px;
    padding: 12px 16px;
    font-weight: 600;
    border: none;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    background: linear-gradient(135deg, #0b5ed7 0%, #0a58ca 100%);
}

/* CSS cho nút xóa lọc */
.clear-filter-btn {
    border-radius: 12px;
    padding: 12px 16px;
    font-weight: 600;
    border: 2px solid #6c757d;
    transition: all 0.3s ease;
}

.clear-filter-btn:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
    transform: translateY(-2px);
}

/* CSS cho label */
.form-label {
    font-size: 13px;
    margin-bottom: 8px;
    color: #6c757d;
}

/* CSS cho card chứa form */
.card-body {
    padding: 24px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

/* CSS cho alert thông tin tìm kiếm */
.alert-info {
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.alert-info .badge {
    font-size: 0.8rem;
    padding: 8px 12px;
    border-radius: 20px;
}

/* CSS cho phân trang */
.pagination {
    gap: 5px;
}

.page-link {
    border-radius: 20px !important;
    border: 2px solid #e9ecef !important;
    color: #6c757d !important;
    padding: 8px 16px !important;
    font-weight: 500 !important;
}

.page-link:hover {
    background-color: #f8f9fa !important;
    border-color: #dee2e6 !important;
    color: #495057 !important;
}

.page-item.active .page-link {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: white !important;
}

.page-item.disabled .page-link {
    background-color: #f8f9fa !important;
    border-color: #e9ecef !important;
    color: #adb5bd !important;
}

/* CSS cho bảng */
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

/* CSS cho badge */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Responsive cho form */
@media (max-width: 768px) {
    .row.g-3 > div {
        margin-bottom: 16px;
    }
    
    .search-input, .filter-select {
        font-size: 16px; /* Tránh zoom trên mobile */
    }
    
    .alert-info .badge {
        display: block;
        margin-bottom: 8px;
        width: fit-content;
    }
}
</style>
@endsection

<!-- Form ẩn để cập nhật trạng thái thanh toán -->
<form id="payment-status-form" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
    <input type="hidden" name="payment_status" id="payment-status-input">
</form>

<script>
// Hàm cập nhật trạng thái thanh toán
function capNhatTrangThaiThanhToan(orderId, newStatus) {
    if (confirm('Bạn có chắc chắn muốn cập nhật trạng thái thanh toán không?')) {
        const form = document.getElementById('payment-status-form');
        const statusInput = document.getElementById('payment-status-input');
        
        // Thiết lập URL action cho form
        form.action = `/admin/orders/${orderId}/payment`;
        
        // Thiết lập giá trị trạng thái thanh toán
        statusInput.value = newStatus;
        
        // Gửi form
        form.submit();
    }
}
</script>