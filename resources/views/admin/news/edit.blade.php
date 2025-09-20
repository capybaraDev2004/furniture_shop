@extends('layouts.admin')

@section('title', 'Chỉnh sửa tin tức')

@section('content')
<div class="admin-news-form-container">
    {{-- Header --}}
    <div class="admin-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-edit"></i>
                Chỉnh sửa tin tức
            </h1>
            <p class="page-subtitle">Cập nhật thông tin tin tức</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
            <a href="{{ route('news.show', $news->slug) }}" class="btn btn-info" target="_blank">
                <i class="fas fa-eye"></i>
                Xem trước
            </a>
        </div>
    </div>

    {{-- Form --}}
    <div class="form-section">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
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
                                       value="{{ old('title', $news->title) }}" 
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
                                          required>{{ old('excerpt', $news->excerpt) }}</textarea>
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
                                          required>{{ old('content', $news->content) }}</textarea>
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
                                    <option value="trend" {{ old('type', $news->type) === 'trend' ? 'selected' : '' }}>Xu hướng</option>
                                    <option value="promotion" {{ old('type', $news->type) === 'promotion' ? 'selected' : '' }}>Khuyến mãi</option>
                                    <option value="general" {{ old('type', $news->type) === 'general' ? 'selected' : '' }}>Tin tức chung</option>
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
                                    <option value="draft" {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                    <option value="published" {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" id="published-at-group" style="{{ old('status', $news->status) === 'published' ? 'display: block;' : 'display: none;' }}">
                                <label for="published_at" class="form-label">
                                    Ngày xuất bản
                                </label>
                                <input type="datetime-local" 
                                       class="form-control @error('published_at') is-invalid @enderror" 
                                       id="published_at" 
                                       name="published_at" 
                                       value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}" />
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
                            @if($news->featured_image)
                                <div class="current-image">
                                    <label class="form-label">Ảnh hiện tại:</label>
                                    <img src="{{ asset($news->featured_image) }}" alt="Current image" class="img-fluid" />
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="featured_image" class="form-label">
                                    {{ $news->featured_image ? 'Thay đổi ảnh' : 'Chọn ảnh' }}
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
                                <label class="form-label">Ảnh mới:</label>
                                <img id="preview-img" src="" alt="Preview" class="img-fluid" />
                            </div>
                        </div>
                    </div>

                    {{-- Thống kê --}}
                    <div class="form-card">
                        <div class="card-header">
                            <h3>
                                <i class="fas fa-chart-bar"></i>
                                Thống kê
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <i class="fas fa-eye"></i>
                                    <span>{{ $news->views }} lượt xem</span>
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Tạo: {{ $news->formatted_created_at }}</span>
                                </div>
                                @if($news->published_at)
                                    <div class="stat-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Xuất bản: {{ $news->formatted_published_at }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="form-card">
                        <div class="card-body">
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i>
                                    Cập nhật tin tức
                                </button>
                                <button type="button" class="btn btn-secondary btn-lg" onclick="resetForm()">
                                    <i class="fas fa-undo"></i>
                                    Khôi phục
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

.current-image {
    margin-bottom: 1rem;
}

.current-image img {
    max-width: 100%;
    max-height: 150px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

.stats-grid {
    display: grid;
    gap: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background: #ffffff;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.stat-item i {
    color: #28a745;
    width: 20px;
    text-align: center;
}

.stat-item span {
    color: #495057;
    font-weight: 500;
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
    text-decoration: none;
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

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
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
    if (confirm('Bạn có chắc chắn muốn khôi phục form về trạng thái ban đầu? Tất cả thay đổi sẽ bị mất.')) {
        location.reload();
    }
}
</script>
@endpush
