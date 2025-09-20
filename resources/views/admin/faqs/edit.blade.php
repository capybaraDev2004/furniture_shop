@extends('layouts.admin')

@section('title', 'Chỉnh sửa FAQ')

@section('content')
<div class="admin-faqs-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-edit"></i>
                Chỉnh sửa FAQ
            </h1>
            <p class="page-subtitle">Cập nhật thông tin câu hỏi thường gặp</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
        </div>
    </div>

    {{-- Form --}}
    <div class="form-section">
        <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="question" class="form-label">
                    <i class="fas fa-question-circle"></i>
                    Câu hỏi <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control @error('question') is-invalid @enderror" 
                       id="question" 
                       name="question" 
                       value="{{ old('question', $faq->question) }}" 
                       placeholder="Nhập câu hỏi..."
                       required>
                @error('question')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="answer" class="form-label">
                    <i class="fas fa-comment-dots"></i>
                    Câu trả lời <span class="text-danger">*</span>
                </label>
                <textarea class="form-control @error('answer') is-invalid @enderror" 
                          id="answer" 
                          name="answer" 
                          rows="8" 
                          placeholder="Nhập câu trả lời chi tiết..."
                          required>{{ old('answer', $faq->answer) }}</textarea>
                @error('answer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="category" class="form-label">
                        <i class="fas fa-tags"></i>
                        Danh mục <span class="text-danger">*</span>
                    </label>
                    <select class="form-control @error('category') is-invalid @enderror" 
                            id="category" 
                            name="category" 
                            required>
                        <option value="">Chọn danh mục</option>
                        <option value="general" {{ old('category', $faq->category) === 'general' ? 'selected' : '' }}>Chung</option>
                        <option value="shipping" {{ old('category', $faq->category) === 'shipping' ? 'selected' : '' }}>Vận chuyển</option>
                        <option value="payment" {{ old('category', $faq->category) === 'payment' ? 'selected' : '' }}>Thanh toán</option>
                        <option value="product" {{ old('category', $faq->category) === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                        <option value="support" {{ old('category', $faq->category) === 'support' ? 'selected' : '' }}>Hỗ trợ</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="sort_order" class="form-label">
                        <i class="fas fa-sort-numeric-down"></i>
                        Thứ tự hiển thị
                    </label>
                    <input type="number" 
                           class="form-control @error('sort_order') is-invalid @enderror" 
                           id="sort_order" 
                           name="sort_order" 
                           value="{{ old('sort_order', $faq->sort_order) }}" 
                           min="0"
                           placeholder="0">
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Số càng nhỏ càng hiển thị trước</small>
                </div>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" 
                           type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1" 
                           {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        <i class="fas fa-toggle-on"></i>
                        Hiển thị trên website
                    </label>
                </div>
            </div>

            {{-- FAQ Info --}}
            <div class="faq-info">
                <h5><i class="fas fa-info-circle"></i> Thông tin FAQ</h5>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ID:</span>
                        <span class="info-value">{{ $faq->id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Lượt xem:</span>
                        <span class="info-value">{{ $faq->views }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Ngày tạo:</span>
                        <span class="info-value">{{ $faq->formatted_created_at }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cập nhật cuối:</span>
                        <span class="info-value">{{ $faq->formatted_updated_at }}</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i>
                    Cập nhật FAQ
                </button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Hủy
                </a>
            </div>
        </form>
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

.form-section {
    background: #ffffff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-label i {
    color: #28a745;
    width: 16px;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.875rem 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.form-control.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
}

.form-check {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px solid #e9ecef;
}

.form-check-input {
    margin-right: 0.75rem;
}

.form-check-label {
    color: #495057;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-check-label i {
    color: #28a745;
}

.faq-info {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin: 2rem 0;
    border: 2px solid #e9ecef;
}

.faq-info h5 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.faq-info h5 i {
    color: #28a745;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    color: #6c757d;
    font-weight: 500;
}

.info-value {
    color: #212529;
    font-weight: 600;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
}

.btn {
    padding: 0.875rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.btn-secondary {
    background: #6c757d;
    border: none;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
