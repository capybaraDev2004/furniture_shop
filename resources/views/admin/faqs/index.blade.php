@extends('layouts.admin')

@section('title', 'Quản lý FAQ')

@section('content')
<div class="admin-faqs-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-question-circle"></i>
                Quản lý FAQ
            </h1>
            <p class="page-subtitle">Quản lý câu hỏi thường gặp cho website</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i>
                Thêm FAQ mới
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filters-section">
        <form method="get" action="" class="filters-form">
            <div class="filter-group">
                <label class="filter-label">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Tìm kiếm theo câu hỏi hoặc câu trả lời..." 
                       value="{{ $request->search ?? '' }}" />
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Danh mục</label>
                <select name="category" class="form-control">
                    <option value="">Tất cả danh mục</option>
                    <option value="general" {{ ($request->category ?? '') === 'general' ? 'selected' : '' }}>Chung</option>
                    <option value="shipping" {{ ($request->category ?? '') === 'shipping' ? 'selected' : '' }}>Vận chuyển</option>
                    <option value="payment" {{ ($request->category ?? '') === 'payment' ? 'selected' : '' }}>Thanh toán</option>
                    <option value="product" {{ ($request->category ?? '') === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                    <option value="support" {{ ($request->category ?? '') === 'support' ? 'selected' : '' }}>Hỗ trợ</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ ($request->status ?? '') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ ($request->status ?? '') === 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                </select>
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Tìm kiếm
                </button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                    Làm mới
                </a>
            </div>
        </form>
    </div>

    {{-- FAQ List --}}
    <div class="faqs-list-section">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Câu hỏi</th>
                        <th>Danh mục</th>
                        <th>Thứ tự</th>
                        <th>Trạng thái</th>
                        <th>Lượt xem</th>
                        <th>Ngày tạo</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqs as $faq)
                        <tr>
                            <td>{{ $faq->id }}</td>
                            <td>
                                <div class="faq-question-cell">
                                    <strong>{{ Str::limit($faq->question, 60) }}</strong>
                                    <small class="text-muted d-block">{{ Str::limit($faq->answer, 80) }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-category category-{{ $faq->category }}" style="color: #212529 !important;">
                                    {{ $faq->category_label }}
                                </span>
                            </td>
                            <td>
                                <span class="sort-order">{{ $faq->sort_order }}</span>
                            </td>
                            <td>
                                <span class="badge badge-status status-{{ $faq->is_active ? 'active' : 'inactive' }}" style="color: #212529 !important;">
                                    @if($faq->is_active)
                                        <i class="fas fa-check-circle"></i>
                                        Hoạt động
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                        Không hoạt động
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="views-count">
                                    <i class="fas fa-eye"></i>
                                    {{ $faq->views }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $faq->formatted_created_at }}</small>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.faqs.show', $faq->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.faqs.edit', $faq->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.faqs.destroy', $faq->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa FAQ này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="empty-state">
                                    <i class="fas fa-question-circle"></i>
                                    <h4>Chưa có FAQ nào</h4>
                                    <p>Hãy tạo FAQ đầu tiên để bắt đầu!</p>
                                    <a href="{{ route('admin.faqs.create') }}" class="btn btn-success">
                                        <i class="fas fa-plus"></i>
                                        Thêm FAQ mới
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($faqs->hasPages())
            <div class="pagination-wrapper">
                {{ $faqs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.admin-faqs-container {
    padding: 2rem;
    background: #f8f9fa;
    min-height: 100vh;
}

.admin-header {
    background: #ffffff;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-title {
    color: #212529;
    font-size: 2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.page-title i {
    color: #28a745;
    background: #e8f5e8;
    padding: 12px;
    border-radius: 10px;
}

.page-subtitle {
    color: #6c757d;
    margin: 0;
    font-size: 1.1rem;
}

.filters-section {
    background: #ffffff;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.filters-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
}

.faqs-list-section {
    background: #ffffff;
    border-radius: 15px;
    padding: 0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.table {
    margin: 0;
}

.table thead th {
    background: #f8f9fa;
    border: none;
    padding: 1.5rem 1rem;
    font-weight: 700;
    color: #495057;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 1.5rem 1rem;
    border: none;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.table tbody tr:hover {
    background: #f8fff9;
}

.faq-question-cell strong {
    color: #212529;
    font-size: 1rem;
    font-weight: 600;
}

.badge-category {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #212529 !important;
}

.category-general {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
}

.category-shipping {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

.category-payment {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.category-product {
    background: linear-gradient(135deg, #fd7e14 0%, #ff8c00 100%);
}

.category-support {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.badge-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #212529 !important;
}

.status-active {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.status-inactive {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
}

.sort-order {
    background: #e9ecef;
    color: #495057;
    padding: 4px 8px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.9rem;
}

.views-count {
    color: #6c757d;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.action-buttons .btn {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 0.9rem;
}

.empty-state {
    padding: 3rem 2rem;
    text-align: center;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.empty-state h4 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin-bottom: 1.5rem;
}

.pagination-wrapper {
    padding: 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.pagination-wrapper .pagination {
    justify-content: center;
    margin: 0;
}

.pagination-wrapper .page-link {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: #28a745;
    font-weight: 600;
    margin: 0 2px;
    padding: 0.75rem 1rem;
}

.pagination-wrapper .page-link:hover {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

.pagination-wrapper .page-item.active .page-link {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        justify-content: center;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>
@endpush
