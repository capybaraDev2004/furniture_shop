@extends('layouts.admin')

@section('title', 'Thêm tin tức mới')

@section('content')
<div class="admin-news-form-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-plus"></i>
                Thêm tin tức mới
            </h1>
            <p class="page-subtitle">Tạo và xuất bản tin tức mới cho website</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
        </div>
    </div>

    {{-- Form --}}
    <div class="form-section">
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-lg-8">
                    {{-- Thông tin cơ bản --}}
                    <div class="form-card">
                        <div class="card-header">
                            <h3>
                                <i class="fas fa-info-circle"></i>
                                Thông tin cơ bản
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="title" class="form-label">
                                    Tiêu đề tin tức <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}" 
                                       placeholder="Nhập tiêu đề tin tức..." 
                                       required />
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="excerpt" class="form-label">
                                    Tóm tắt <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                          id="excerpt" 
                                          name="excerpt" 
                                          rows="3" 
                                          placeholder="Nhập tóm tắt ngắn gọn về tin tức..." 
                                          required>{{ old('excerpt') }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Tối đa 500 ký tự</small>
                            </div>

                            <div class="form-group">
                                <label for="content" class="form-label">
                                    Nội dung chi tiết <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                          id="content" 
                                          name="content" 
                                          rows="15" 
                                          placeholder="Nhập nội dung chi tiết của tin tức..." 
                                          required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Sử dụng HTML để định dạng nội dung</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    {{-- Cài đặt --}}
                    <div class="form-card">
                        <div class="card-header">
                            <h3>
                                <i class="fas fa-cogs"></i>
                                Cài đặt
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="type" class="form-label">
                                    Loại tin tức <span class="text-danger">*</span>
                                </label>
                                <select class="form-control @error('type') is-invalid @enderror" 
                                        id="type" 
                                        name="type" 
                                        required>
                                    <option value="">Chọn loại tin tức</option>
                                    <option value="trend" {{ old('type') === 'trend' ? 'selected' : '' }}>Xu hướng</option>
                                    <option value="promotion" {{ old('type') === 'promotion' ? 'selected' : '' }}>Khuyến mãi</option>
                                    <option value="general" {{ old('type') === 'general' ? 'selected' : '' }}>Tin tức chung</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status" class="form-label">
                                    Trạng thái <span class="text-danger">*</span>
                                </label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Xuất bản ngay</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" id="published-at-group" style="display: none;">
                                <label for="published_at" class="form-label">
                                    Ngày xuất bản
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('published_at') is-invalid @enderror" 
                                       id="published_at" 
                                       name="published_at" 
                                       value="{{ old('published_at') }}" />
                                @error('published_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Ảnh đại diện --}}
                    <div class="form-card">
                        <div class="card-header">
                            <h3>
                                <i class="fas fa-image"></i>
                                Ảnh đại diện
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="featured_image" class="form-label">
                                    Chọn ảnh
                                </label>
                                <input type="file" 
                                       class="form-control @error('featured_image') is-invalid @enderror" 
                                       id="featured_image" 
                                       name="featured_image" 
                                       accept="image/*" />
                                @error('featured_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Định dạng: JPG, PNG, GIF. Kích thước tối đa: 2MB</small>
                            </div>

                            <div class="image-preview" id="image-preview" style="display: none;">
                                <img id="preview-img" src="" alt="Preview" class="img-fluid" />
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-card">
                        <div class="card-body">
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i>
                                    Lưu tin tức
                                </button>
                                <button type="button" class="btn btn-secondary btn-lg" onclick="resetForm()">
                                    <i class="fas fa-undo"></i>
                                    Làm mới
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.admin-news-form-container {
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

.form-card {
    background: #f8f9fa;
    border-radius: 12px;
    margin-bottom: 2rem;
    border: 2px solid #e9ecef;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem;
    border-bottom: 2px solid #dee2e6;
}

.card-header h3 {
    color: #212529;
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.card-header h3 i {
    color: #28a745;
    background: #e8f5e8;
    padding: 8px;
    border-radius: 8px;
}

.card-body {
    padding: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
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

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.form-text {
    font-size: 0.875rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

.image-preview {
    margin-top: 1rem;
    text-align: center;
}

.image-preview img {
    max-width: 100%;
    max-height: 200px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn {
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    cursor: pointer;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-lg {
    padding: 15px 30px;
    font-size: 1.1rem;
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
    
    .btn-lg {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý thay đổi trạng thái
    const statusSelect = document.getElementById('status');
    const publishedAtGroup = document.getElementById('published-at-group');
    
    statusSelect.addEventListener('change', function() {
        if (this.value === 'published') {
            publishedAtGroup.style.display = 'block';
            // Set default datetime to now
            const now = new Date();
            const datetime = now.toISOString().slice(0, 16);
            document.getElementById('published_at').value = datetime;
        } else {
            publishedAtGroup.style.display = 'none';
        }
    });

    // Xử lý preview ảnh
    const imageInput = document.getElementById('featured_image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });
});

function resetForm() {
    if (confirm('Bạn có chắc chắn muốn làm mới form? Tất cả dữ liệu sẽ bị mất.')) {
        document.querySelector('form').reset();
        document.getElementById('image-preview').style.display = 'none';
        document.getElementById('published-at-group').style.display = 'none';
    }
}
</script>
@endpush
