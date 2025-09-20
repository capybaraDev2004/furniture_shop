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
            <li class="breadcrumb-item active" aria-current="page">Chi tiết #{{ $user->id }}</li>
        </ol>
    </nav>

    <!-- Tiêu đề trang -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user me-2"></i>Chi tiết người dùng
            </h1>
            <p class="text-muted mb-0">Thông tin chi tiết về người dùng #{{ $user->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Chỉnh sửa
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Thông tin cơ bản -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Thông tin cơ bản
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Tên đầy đủ</label>
                                <div class="info-value">{{ $user->name }}</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Email</label>
                                <div class="info-value">
                                    <i class="fas fa-envelope me-2 text-muted"></i>
                                    {{ $user->email }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Vai trò</label>
                                <div class="info-value">
                                    @if($user->is_admin)
                                        <span class="badge bg-danger rounded-pill">
                                            <i class="fas fa-shield-alt me-1"></i>Admin
                                        </span>
                                    @else
                                        <span class="badge bg-primary rounded-pill">
                                            <i class="fas fa-user me-1"></i>{{ $user->role ?? 'Khách hàng' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Trạng thái xác thực</label>
                                <div class="info-value">
                                    @if(!empty($user->email_verified_at))
                                        <span class="badge bg-success rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i>Đã xác thực
                                        </span>
                                        <div class="text-muted mt-1">
                                            <small>
                                                <i class="fas fa-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($user->email_verified_at)->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    @else
                                        <span class="badge bg-warning rounded-pill">
                                            <i class="fas fa-clock me-1"></i>Chưa xác thực
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Ngày tạo tài khoản</label>
                                <div class="info-value">
                                    <i class="fas fa-calendar-plus me-2 text-muted"></i>
                                    {{ optional($user->created_at)->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-bold text-muted">Lần cập nhật cuối</label>
                                <div class="info-value">
                                    <i class="fas fa-calendar-check me-2 text-muted"></i>
                                    {{ optional($user->updated_at)->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thống kê và hành động -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2 text-success"></i>Thống kê
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        // Sửa lỗi: sử dụng 'total' thay vì 'total_amount'
                        $orderCount = method_exists($user, 'orders') ? $user->orders()->count() : 0;
                        $totalSpent = method_exists($user, 'orders') ? $user->orders()->where('status', 'paid')->sum('total') : 0;
                    @endphp
                    
                    <div class="stats-item mb-4">
                        <div class="stats-icon bg-primary">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <div class="stats-content">
                            <div class="stats-number">{{ number_format($orderCount) }}</div>
                            <div class="stats-label">Tổng đơn hàng</div>
                        </div>
                    </div>
                    
                    <div class="stats-item mb-4">
                        <div class="stats-icon bg-success">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                        <div class="stats-content">
                            <div class="stats-number">{{ number_format($totalSpent, 0, ',', '.') }}đ</div>
                            <div class="stats-label">Tổng chi tiêu</div>
                        </div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-icon bg-info">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                        <div class="stats-content">
                            <div class="stats-number">{{ $user->created_at->diffForHumans() }}</div>
                            <div class="stats-label">Tham gia</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danh sách đơn hàng gần đây -->
    @if($orderCount > 0)
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2 text-info"></i>Đơn hàng gần đây
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->orders()->latest()->take(5)->get() as $order)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">#{{ $order->id }}</span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-bold">{{ number_format($order->total, 0, ',', '.') }}đ</td>
                                    <td>
                                        @php
                                            $statusClass = match($order->status) {
                                                'paid' => 'success',
                                                'pending' => 'warning',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                            $statusText = match($order->status) {
                                                'paid' => 'Đã thanh toán',
                                                'pending' => 'Chờ xử lý',
                                                'cancelled' => 'Đã hủy',
                                                default => ucfirst($order->status)
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- CSS tùy chỉnh -->
<style>
.user-detail-page {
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

.info-item {
    margin-bottom: 1rem;
}

.info-value {
    font-size: 1rem;
    color: #2d3748;
    padding: 0.5rem 0;
}

.stats-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 10px;
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.25rem;
}

.stats-content {
    flex: 1;
}

.stats-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
    line-height: 1;
}

.stats-label {
    color: #6c757d;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
}

.table th {
    font-weight: 600;
    color: #495057;
    border-top: none;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #f1f3f4;
}

.btn {
    border-radius: 8px;
    padding: 0.5rem 1rem;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.text-gray-800 {
    color: #2d3748 !important;
}

.shadow-sm {
    box-shadow: 0 2px 10px rgba(0,0,0,0.08) !important;
}
</style>
@endsection