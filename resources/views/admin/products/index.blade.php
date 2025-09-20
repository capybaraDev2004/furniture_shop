@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-boxes me-2"></i>Quản lý sản phẩm
            </h1>
            <p class="text-muted">Quản lý tất cả sản phẩm trong hệ thống</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus me-2"></i>Thêm sản phẩm mới
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Thống kê nhanh -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng sản phẩm
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $products->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Sản phẩm có giảm giá
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $products->where('discount_percentage', '>', 0)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Sản phẩm hết hàng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $products->where('stock', '<=', 0)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Danh mục
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $products->unique('category_id')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    <!-- Thanh tìm kiếm và bộ lọc -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary" style="color: #fff !important;">
                <i class="fas fa-search me-2"></i>Tìm kiếm và bộ lọc
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.products.index') }}" id="searchForm">
                <div class="row g-3">
                    <!-- Tìm kiếm theo tên -->
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm sản phẩm</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Nhập tên sản phẩm...">
                        </div>
                    </div>

                    <!-- Lọc theo danh mục -->
                    <div class="col-md-3">
                        <label for="category" class="form-label">Danh mục</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lọc theo trạng thái -->
                    <div class="col-md-3">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Tất cả trạng thái</option>
                            <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>
                                Còn hàng
                            </option>
                            <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>
                                Hết hàng
                            </option>
                        </select>
                    </div>

                    <!-- Lọc theo giá -->
                    <div class="col-md-2">
                        <label for="price_range" class="form-label">Khoảng giá</label>
                        <select class="form-select" id="price_range" name="price_range">
                            <option value="">Tất cả giá</option>
                            <option value="0-100000" {{ request('price_range') == '0-100000' ? 'selected' : '' }}>
                                Dưới 100k
                            </option>
                            <option value="100000-500000" {{ request('price_range') == '100000-500000' ? 'selected' : '' }}>
                                100k - 500k
                            </option>
                            <option value="500000-1000000" {{ request('price_range') == '500000-1000000' ? 'selected' : '' }}>
                                500k - 1M
                            </option>
                            <option value="1000000+" {{ request('price_range') == '1000000+' ? 'selected' : '' }}>
                                Trên 1M
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex gap-2 flex-wrap">
                            <!-- Nút tìm kiếm -->
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Tìm kiếm
                            </button>

                            <!-- Nút hiển thị tất cả -->
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-2"></i>Phân trang
                            </a>

                            <!-- Nút xóa bộ lọc -->
                            @if(request('search') || request('category') || request('status') || request('price_range'))
                                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-times me-2"></i>Xóa bộ lọc
                                </a>
                            @endif

                            <!-- Nút hiển thị tất cả trong 1 trang -->
                            <button type="button" class="btn btn-success" id="showAllBtn">
                                <i class="fas fa-th-large me-2"></i>Hiển thị tất cả (1 trang)
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Kết quả tìm kiếm -->
            @if(request('search') || request('category') || request('status') || request('price_range'))
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Kết quả tìm kiếm:</strong>
                    @if(request('search'))
                        Tìm kiếm: "{{ request('search') }}"
                    @endif
                    @if(request('category'))
                        @php
                            $selectedCategory = $categories->firstWhere('id', request('category'));
                        @endphp
                        @if($selectedCategory)
                            | Danh mục: {{ $selectedCategory->name }}
                        @endif
                    @endif
                    @if(request('status'))
                        | Trạng thái: {{ request('status') == 'in_stock' ? 'Còn hàng' : 'Hết hàng' }}
                    @endif
                    @if(request('price_range'))
                        | Giá: {{ request('price_range') }}
                    @endif
                    <span class="ms-2">({{ $products->total() }} kết quả)</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Bảng sản phẩm -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary" style="color: #fff !important;">
                <i class="fas fa-list me-2"></i>Danh sách sản phẩm
            </h6>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" id="refreshBtn">
                    <i class="fas fa-sync-alt me-1"></i>Làm mới
                </button>
            </div>
        </div>
        <div class="card-body">
                <div class="table-responsive">
                <table class="table table-hover" id="productsTable">
                        <thead class="table-light">
                            <tr>
                            <th width="50">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                                <th width="80">Ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                            <th>Giá gốc</th>
                            <th>Giá giảm</th>
                            <th>Giảm giá</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                                <th width="150">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($products as $product)
                        <tr class="product-row" data-id="{{ $product->id }}">
                            <td>
                                <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
                            </td>
                            <td>
                                <div class="product-image-container">
                                    @if($product->image)
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                             class="product-thumbnail" 
                                             onerror="this.src='{{ asset('images/no-image.png') }}'">
                                    @else
                                        <div class="no-image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </div>
                                </td>
                                <td>
                                <div class="product-info">
                                    <h6 class="mb-1 fw-bold">{{ $product->name }}</h6>
                                    @if($product->description)
                                        <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                    @endif
                                </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $product->category->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                <span class="text-decoration-line-through text-muted">
                                    {{ number_format($product->original_price, 0, ',', '.') }}₫
                                </span>
                            </td>
                            <td>
                                @if($product->discounted_price)
                                    <span class="fw-bold text-danger">
                                        {{ number_format($product->discounted_price, 0, ',', '.') }}₫
                                    </span>
                                @else
                                    <span class="fw-bold text-primary">
                                        {{ number_format($product->original_price, 0, ',', '.') }}₫
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($product->discount_percentage)
                                    <span class="badge bg-danger">
                                        -{{ $product->discount_percentage }}%
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($product->stock > 0)
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                                </td>
                                <td>
                                @if($product->stock > 0)
                                    <span class="badge bg-success">Còn hàng</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="btn btn-outline-primary btn-sm" 
                                       title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm delete-product" 
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <a href="#" 
                                       class="btn btn-outline-info btn-sm" 
                                       title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="empty-state">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Chưa có sản phẩm nào</h5>
                                    <p class="text-muted">Hãy thêm sản phẩm đầu tiên để bắt đầu</p>
                                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Thêm sản phẩm
                                    </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Phân trang -->
            @if($products->hasPages())
                <div class="pagination-container">
                    <div class="pagination-info text-center mb-3">
                        <span class="text-muted">
                            Hiển thị {{ $products->firstItem() ?? 0 }} đến {{ $products->lastItem() ?? 0 }} 
                            trong tổng số {{ $products->total() }} kết quả
                        </span>
                    </div>
                    
                    <div class="custom-pagination">
                        <!-- Nút Trước -->
                        @if($products->onFirstPage())
                            <button class="pagination-btn pagination-btn-disabled" disabled>
                                <i class="fas fa-chevron-left me-1"></i>Trước
                            </button>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="pagination-btn">
                                <i class="fas fa-chevron-left me-1"></i>Trước
                            </a>
                        @endif

                        <!-- Các trang số -->
                        @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if($page == $products->currentPage())
                                <span class="pagination-page pagination-page-active">{{ $page }}</span>
                            @elseif($page <= 3 || $page > $products->lastPage() - 2)
                                <a href="{{ $url }}" class="pagination-page">{{ $page }}</a>
                            @elseif($page == 4 && $products->currentPage() > 6)
                                <span class="pagination-ellipsis">...</span>
                            @elseif($page == $products->lastPage() - 3 && $products->currentPage() < $products->lastPage() - 5)
                                <span class="pagination-ellipsis">...</span>
                            @endif
                        @endforeach

                        <!-- Nút Tiếp -->
                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="pagination-btn">
                                Tiếp<i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        @else
                            <button class="pagination-btn pagination-btn-disabled" disabled>
                                Tiếp<i class="fas fa-chevron-right ms-1"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal xác nhận xóa -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Xác nhận xóa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa sản phẩm <strong id="deleteProductName"></strong>?</p>
                <p class="text-danger small">Hành động này không thể hoàn tác!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Xóa sản phẩm</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Card styling */
.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    border-radius: 0.75rem;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 0.75rem 0.75rem 0 0 !important;
    border: none;
}

/* Border left cards */
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

/* Product image */
.product-image-container {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.product-thumbnail {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9ecef;
    color: #6c757d;
}

/* Product info */
.product-info h6 {
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Badges */
.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
}

/* Buttons */
.btn-group .btn {
    border-radius: 0.375rem;
    margin: 0 2px;
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-outline-info:hover {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
}

/* Table styling */
.table {
    margin-bottom: 0;
}

.table thead th {
    border-top: none;
    border-bottom: 2px solid #e3e6f0;
    font-weight: 600;
    color: #5a5c69;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.1rem;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f8f9fc;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Empty state */
.empty-state {
    padding: 3rem 1rem;
}

.empty-state i {
    color: #d1d3e2;
}

/* Pagination */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border: none;
    color: #5a5c69;
    padding: 0.75rem 1rem;
    margin: 0 0.25rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.page-link:hover {
    background-color: #eaecf4;
    color: #2c3e50;
    transform: translateY(-1px);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin: 2px 0;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-row {
    animation: fadeInUp 0.3s ease-out;
}

/* Checkbox styling */
.form-check-input {
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

/* Custom Pagination Styles */
.pagination-container {
    margin-top: 2rem;
    padding: 1rem 0;
}

.pagination-info {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 1.5rem;
}

.custom-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.pagination-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.75rem 1.25rem;
    border: 2px solid #e9ecef;
    background: white;
    color: #495057;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
    min-width: 100px;
    justify-content: center;
}

.pagination-btn:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #212529;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
}

.pagination-btn-disabled {
    opacity: 0.6;
    cursor: not-allowed;
    background: #f8f9fa;
    color: #adb5bd;
}

.pagination-btn-disabled:hover {
    transform: none;
    box-shadow: none;
    background: #f8f9fa;
    border-color: #e9ecef;
}

.pagination-page {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border: 2px solid #e9ecef;
    background: white;
    color: #495057;
    text-decoration: none;
    border-radius: 50%;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.pagination-page:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
    color: #212529;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
}

.pagination-page-active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    transform: translateY(-2px);
}

.pagination-ellipsis {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border: 2px solid #e9ecef;
    background: white;
    color: #6c757d;
    border-radius: 50%;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: default;
}

/* Responsive pagination */
@media (max-width: 768px) {
    .custom-pagination {
        gap: 0.25rem;
    }
    
    .pagination-btn {
        padding: 0.6rem 1rem;
        font-size: 0.85rem;
        min-width: 90px;
    }
    
    .pagination-page {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }
    
    .pagination-ellipsis {
        width: 40px;
        height: 40px;
    }
}

@media (max-width: 576px) {
    .pagination-btn {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        min-width: 80px;
    }
    
    .pagination-page {
        width: 35px;
        height: 35px;
        font-size: 0.85rem;
    }
    
    .pagination-ellipsis {
        width: 35px;
        height: 35px;
    }
}

/* Animation cho pagination */
@keyframes paginationFadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.custom-pagination > * {
    animation: paginationFadeIn 0.4s ease-out;
}

.custom-pagination > *:nth-child(1) { animation-delay: 0.1s; }
.custom-pagination > *:nth-child(2) { animation-delay: 0.2s; }
.custom-pagination > *:nth-child(3) { animation-delay: 0.3s; }
.custom-pagination > *:nth-child(4) { animation-delay: 0.4s; }
.custom-pagination > *:nth-child(5) { animation-delay: 0.5s; }
.custom-pagination > *:nth-child(6) { animation-delay: 0.6s; }
.custom-pagination > *:nth-child(7) { animation-delay: 0.7s; }
.custom-pagination > *:nth-child(8) { animation-delay: 0.8s; }

/* Search and filter styles */
.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #6c757d;
}

.form-control:focus,
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn {
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
}

.btn-outline-danger {
    border-color: #dc3545;
    color: #dc3545;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}

/* Alert styling */
.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border: 1px solid #bee5eb;
    color: #0c5460;
    border-radius: 0.5rem;
}

/* Highlight search results */
.highlight-search {
    background-color: #fff3cd;
    color: #856404;
    padding: 0.1rem 0.3rem;
    border-radius: 0.25rem;
    font-weight: bold;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .col-md-4, .col-md-3, .col-md-2 {
        margin-bottom: 1rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}

/* Animation for search form */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card-body {
    animation: slideDown 0.4s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select all functionality
    const selectAll = document.getElementById('selectAll');
    const productCheckboxes = document.querySelectorAll('.product-checkbox');
    
    selectAll.addEventListener('change', function() {
        productCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Delete product functionality
    const deleteButtons = document.querySelectorAll('.delete-product');
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const deleteForm = document.getElementById('deleteForm');
    const deleteProductName = document.getElementById('deleteProductName');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            
            deleteProductName.textContent = productName;
            deleteForm.action = `/admin/products/${productId}`;
    deleteModal.show();
        });
    });
    
    // Refresh button
    const refreshBtn = document.getElementById('refreshBtn');
    refreshBtn.addEventListener('click', function() {
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang tải...';
        this.disabled = true;
        
        setTimeout(() => {
            location.reload();
        }, 500);
    });
    
    // Row selection
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('.product-row');
            if (this.checked) {
                row.style.backgroundColor = '#f8f9fc';
                row.style.borderLeft = '3px solid #667eea';
            } else {
                row.style.backgroundColor = '';
                row.style.borderLeft = '';
            }
        });
    });

    // Chức năng hiển thị tất cả sản phẩm trong 1 trang
    const showAllBtn = document.getElementById('showAllBtn');
    showAllBtn.addEventListener('click', function() {
        // Hiển thị loading
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang tải...';
        this.disabled = true;
        
        // Chuyển hướng đến trang hiển thị tất cả
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('per_page', '1000'); // Hiển thị 1000 sản phẩm mỗi trang
        currentUrl.searchParams.set('show_all', 'true');
        
        window.location.href = currentUrl.toString();
    });

    // Tự động submit form khi thay đổi bộ lọc
    const filterSelects = document.querySelectorAll('#category, #status, #price_range');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    });

    // Xử lý tìm kiếm với Enter
    const searchInput = document.getElementById('search');
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('searchForm').submit();
        }
    });

    // Highlight từ khóa tìm kiếm trong bảng
    const searchTerm = '{{ request('search') }}';
    if (searchTerm) {
        const productNames = document.querySelectorAll('.product-info h6');
        productNames.forEach(nameElement => {
            const text = nameElement.textContent;
            const highlightedText = text.replace(
                new RegExp(searchTerm, 'gi'),
                match => `<mark class="highlight-search">${match}</mark>`
            );
            nameElement.innerHTML = highlightedText;
        });
    }
});
</script>
@endsection
