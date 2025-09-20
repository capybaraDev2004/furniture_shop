@extends('layouts.admin')

@section('title', 'Thêm FAQ mới')

@section('content')
<div class="admin-faqs-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i>
                Thêm FAQ mới
            </h1>
            <p class="page-subtitle">Tạo câu hỏi thường gặp mới cho website</p>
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
        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="question" class="form-label">
                    <i class="fas fa-question-circle"></i>
                    Câu hỏi <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control @error('question') is-invalid @enderror" 
                       id="question" 
                       name="question" 
                       value="{{ old('question') }}" 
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
                          required>{{ old('answer') }}</textarea>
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
                        <option value="general" {{ old('category') === 'general' ? 'selected' : '' }}>Chung</option>
                        <option value="shipping" {{ old('category') === 'shipping' ? 'selected' : '' }}>Vận chuyển</option>
                        <option value="payment" {{ old('category') === 'payment' ? 'selected' : '' }}>Thanh toán</option>
                        <option value="product" {{ old('category') === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                        <option value="support" {{ old('category') === 'support' ? 'selected' : '' }}>Hỗ trợ</option>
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
                           value="{{ old('sort_order', 0) }}" 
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
                           {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        <i class="fas fa-toggle-on"></i>
                        Hiển thị trên website
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i>
                    Lưu FAQ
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
}
</style>
@endpush
