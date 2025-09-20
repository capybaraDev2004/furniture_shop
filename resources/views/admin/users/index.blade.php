@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header với tiêu đề và thống kê -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-users me-2"></i>Quản lý người dùng
            </h1>
            <p class="text-muted mb-0">Quản lý tất cả người dùng trong hệ thống</p>
        </div>
        <div class="text-end">
            <div class="h4 text-primary mb-0">{{ $users->total() }}</div>
            <small class="text-muted">Tổng số người dùng</small>
        </div>
    </div>

    <!-- Bộ lọc nâng cao -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>Bộ lọc tìm kiếm
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tìm kiếm</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Tên, email...">
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Vai trò</label>
                    <select name="role" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="admin" {{ $role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="customer" {{ $role == 'customer' ? 'selected' : '' }}>Khách hàng</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Trạng thái Email</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="verified" {{ $status == 'verified' ? 'selected' : '' }}>Đã xác thực</option>
                        <option value="unverified" {{ $status == 'unverified' ? 'selected' : '' }}>Chưa xác thực</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Sắp xếp</label>
                    <select name="sort" class="form-select">
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                        <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                        <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                    </select>
                </div>
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Tìm kiếm
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Xóa lọc
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Hiển thị bộ lọc đang áp dụng -->
    @if($q || $role || $status || $sort != 'newest')
        <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Bộ lọc đang áp dụng:</strong>
            @if($q)
                <span class="badge bg-primary me-2">Tìm kiếm: "{{ $q }}"</span>
            @endif
            @if($role)
                <span class="badge bg-info me-2">Vai trò: {{ $role == 'admin' ? 'Admin' : 'Khách hàng' }}</span>
            @endif
            @if($status)
                <span class="badge bg-warning me-2">Trạng thái: {{ $status == 'verified' ? 'Đã xác thực' : 'Chưa xác thực' }}</span>
            @endif
            @if($sort != 'newest')
                <span class="badge bg-secondary me-2">Sắp xếp: {{ $sort == 'oldest' ? 'Cũ nhất' : ($sort == 'name_asc' ? 'Tên A-Z' : 'Tên Z-A') }}</span>
            @endif
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-info ms-2">
                <i class="fas fa-times me-1"></i>Xóa tất cả
            </a>
        </div>
    @endif

    <!-- Thông báo thành công -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Bảng người dùng -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-list me-2"></i>Danh sách người dùng
                @if($users->total() > 0)
                    <span class="badge bg-primary ms-2">{{ $users->total() }} người dùng</span>
                @endif
            </h6>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3">Hiển thị {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} / {{ $users->total() }}</span>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 px-3 py-3 text-center" style="width: 80px;">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-hashtag me-1 text-muted"></i>ID
                                </div>
                            </th>
                            <th class="border-0 px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user me-2 text-muted"></i>Thông tin
                                </div>
                            </th>
                            <th class="border-0 px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope me-2 text-muted"></i>Email
                                </div>
                            </th>
                            <th class="border-0 px-3 py-3 text-center" style="width: 120px;">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user-tag me-2 text-muted"></i>Vai trò
                                </div>
                            </th>
                            <th class="border-0 px-4 py-3" style="width: 160px;">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar me-2 text-muted"></i>Ngày tạo
                                </div>
                            </th>
                            <th class="border-0 px-3 py-3 text-center" style="width: 180px;">
                                <i class="fas fa-cogs me-2 text-muted"></i>Hành động
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            <tr class="user-row">
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-secondary rounded-pill fs-6">#{{ $u->id }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-placeholder me-3">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="user-info">
                                            <div class="fw-bold text-dark mb-1">{{ $u->name }}</div>
                                            <div class="verification-status">
                                                @if(!empty($u->email_verified_at))
                                                    <i class="fas fa-check-circle text-success me-1"></i>
                                                    <span class="text-success">Đã xác thực</span>
                                                @else
                                                    <i class="fas fa-clock text-warning me-1"></i>
                                                    <span class="text-warning">Chưa xác thực</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="email-cell">
                                        <i class="fas fa-envelope text-muted me-2"></i>
                                        <span class="text-break">{{ $u->email }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($u->is_admin)
                                        <span class="badge bg-danger rounded-pill role-badge">
                                            <i class="fas fa-shield-alt me-1"></i>Admin
                                        </span>
                                    @else
                                        <span class="badge bg-primary rounded-pill role-badge">
                                            <i class="fas fa-user me-1"></i>{{ $u->role ?? 'Khách hàng' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="date-cell">
                                        <div class="date-main">
                                            <i class="fas fa-calendar-day me-1 text-muted"></i>
                                            {{ optional($u->created_at)->format('d/m/Y') }}
                                        </div>
                                        <div class="date-time text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ optional($u->created_at)->format('H:i') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.users.show', $u) }}" 
                                           class="btn btn-sm btn-outline-info action-btn" 
                                           title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $u) }}" 
                                           class="btn btn-sm btn-outline-warning action-btn" 
                                           title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" 
                                              action="{{ route('admin.users.destroy', $u) }}" 
                                              class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger action-btn" 
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Không có người dùng nào</h5>
                                        <p class="text-muted">
                                            @if($q || $role || $status || $sort != 'newest')
                                                Hãy thử thay đổi bộ lọc tìm kiếm
                                            @else
                                                Chưa có người dùng nào trong hệ thống
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Phân trang tùy chỉnh -->
    @if($users->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Phân trang người dùng">
                {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    @endif
</div>

<!-- CSS tùy chỉnh -->
<style>
.user-management-page {
    background-color: #f8f9fa;
    min-height: 100vh;
}

.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    padding: 1.25rem 1.5rem;
}

.table {
    margin-bottom: 0;
    font-size: 0.9rem;
}

.table th {
    font-weight: 600;
    color: #495057;
    border-top: none;
    font-size: 0.875rem;
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #f1f3f4;
    padding: 1rem 1.5rem;
}

.user-row {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.user-row:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-left-color: #667eea;
}

.avatar-placeholder {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.user-info {
    flex: 1;
}

.verification-status {
    font-size: 0.8rem;
    font-weight: 500;
}

.email-cell {
    display: flex;
    align-items: center;
    max-width: 300px;
}

.email-cell span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.role-badge {
    font-size: 0.75rem;
    padding: 0.6em 0.8em;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.date-cell {
    text-align: center;
}

.date-main {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.date-time {
    font-size: 0.8rem;
    opacity: 0.8;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px !important;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    border-color: currentColor;
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
    font-weight: 500;
}

.badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%) !important;
    font-size: 0.7rem;
    padding: 0.4em 0.6em;
}

.empty-state {
    padding: 3rem 2rem;
}

.empty-state i {
    opacity: 0.4;
}

.form-control, .form-select {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

.input-group-text {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #e9ecef;
    border-right: none;
    border-radius: 10px 0 0 10px;
}

.alert {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border-left: 4px solid #17a2b8;
}

.pagination {
    gap: 0.5rem;
}

.page-link {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    color: #667eea;
    padding: 0.75rem 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.page-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.text-gray-800 {
    color: #2d3748 !important;
}

.shadow-sm {
    box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table th, .table td {
        padding: 0.75rem 1rem;
    }
    
    .avatar-placeholder {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
    }
}

/* Smooth animations */
.card, .btn, .badge, .table {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Custom scrollbar for table */
.table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endsection