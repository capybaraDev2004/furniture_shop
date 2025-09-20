@extends('layouts.admin')

@section('title', 'Chi tiết FAQ')

@section('content')
<div class="admin-faqs-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-eye"></i>
                Chi tiết FAQ
            </h1>
            <p class="page-subtitle">Xem thông tin chi tiết câu hỏi thường gặp</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i>
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
        </div>
    </div>

    {{-- FAQ Details --}}
    <div class="faq-details-section">
        <div class="faq-content">
            <div class="faq-question">
                <h2>
                    <i class="fas fa-question-circle"></i>
                    {{ $faq->question }}
                </h2>
            </div>
            
            <div class="faq-answer">
                <h3><i class="fas fa-comment-dots"></i> Câu trả lời:</h3>
                <div class="answer-content">
                    {!! nl2br(e($faq->answer)) !!}
                </div>
            </div>
        </div>

        {{-- FAQ Meta Info --}}
        <div class="faq-meta">
            <div class="meta-card">
                <h4><i class="fas fa-info-circle"></i> Thông tin FAQ</h4>
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">ID:</span>
                        <span class="meta-value">{{ $faq->id }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Danh mục:</span>
                        <span class="meta-value">
                            <span class="badge badge-category category-{{ $faq->category }}">
                                {{ $faq->category_label }}
                            </span>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Thứ tự:</span>
                        <span class="meta-value">{{ $faq->sort_order }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Trạng thái:</span>
                        <span class="meta-value">
                            <span class="badge badge-status status-{{ $faq->is_active ? 'active' : 'inactive' }}">
                                @if($faq->is_active)
                                    <i class="fas fa-check-circle"></i>
                                    Hoạt động
                                @else
                                    <i class="fas fa-times-circle"></i>
                                    Không hoạt động
                                @endif
                            </span>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Lượt xem:</span>
                        <span class="meta-value">{{ $faq->views }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Ngày tạo:</span>
                        <span class="meta-value">{{ $faq->formatted_created_at }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Cập nhật cuối:</span>
                        <span class="meta-value">{{ $faq->formatted_updated_at }}</span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="action-card">
                <h4><i class="fas fa-cogs"></i> Thao tác</h4>
                <div class="action-buttons">
                    <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i>
                        Chỉnh sửa
                    </a>
                    <form action="{{ route('admin.faqs.destroy', $faq->id) }}" 
                          method="POST" 
                          class="d-inline"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa FAQ này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i>
                            Xóa
                        </button>
                    </form>
                    <a href="{{ route('faqs.show', $faq->id) }}" 
                       class="btn btn-info" 
                       target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        Xem trên website
                    </a>
                </div>
            </div>
        </div>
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

.faq-details-section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

.faq-content {
    background: #ffffff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.faq-question h2 {
    color: #212529;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

.faq-question h2 i {
    color: #28a745;
    background: #e8f5e8;
    padding: 8px;
    border-radius: 8px;
}

.faq-answer h3 {
    color: #495057;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.faq-answer h3 i {
    color: #28a745;
}

.answer-content {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    border-left: 4px solid #28a745;
    line-height: 1.6;
    color: #495057;
    font-size: 1rem;
}

.faq-meta {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.meta-card, .action-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.meta-card h4, .action-card h4 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.meta-card h4 i, .action-card h4 i {
    color: #28a745;
}

.meta-grid {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.meta-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.meta-item:last-child {
    border-bottom: none;
}

.meta-label {
    color: #6c757d;
    font-weight: 500;
}

.meta-value {
    color: #212529;
    font-weight: 600;
}

.badge-category {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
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
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    color: #212529 !important;
}

.status-active {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.status-inactive {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.btn {
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
    color: #212529;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

.btn-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
}

.btn-info:hover {
    background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .faq-details-section {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: row;
        flex-wrap: wrap;
    }
}
</style>
@endpush
