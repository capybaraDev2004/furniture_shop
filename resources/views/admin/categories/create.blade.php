@extends('layouts.admin')

@section('title', 'Thêm danh mục mới')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-folder-plus text-primary me-2"></i>
                Thêm danh mục mới
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.categories.index') }}">
                            <i class="fas fa-folder me-1"></i>Danh mục
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Thêm mới</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Quay lại
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Thông tin danh mục
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-tag me-1 text-primary"></i>
                                Tên danh mục <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Nhập tên danh mục..."
                                   maxlength="255"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-lightbulb me-1 text-info"></i>
                                Tên danh mục sẽ được hiển thị cho khách hàng (tối đa 255 ký tự)
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-1 text-primary"></i>
                                Mô tả danh mục
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      maxlength="800"
                                      placeholder="Nhập mô tả chi tiết về danh mục...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-lightbulb me-1 text-info"></i>
                                Mô tả giúp khách hàng hiểu rõ hơn về danh mục này (tối đa 800 ký tự)
                                <span class="text-muted ms-2" id="charCount">0/800</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="slug" class="form-label fw-bold">
                                <i class="fas fa-link me-1 text-primary"></i>
                                Slug (URL thân thiện)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-globe"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('slug') is-invalid @enderror" 
                                       id="slug" 
                                       name="slug" 
                                       value="{{ old('slug') }}" 
                                       maxlength="800"
                                       placeholder="ten-danh-muc">
                            </div>
                            @error('slug')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-lightbulb me-1 text-info"></i>
                                Slug sẽ được tạo tự động từ tên danh mục nếu để trống (tối đa 800 ký tự)
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="fas fa-undo me-1"></i>
                                Làm mới
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i>
                                Lưu danh mục
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript để tự động tạo slug và đếm ký tự -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const descriptionInput = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    
    // Tự động tạo slug khi nhập tên
    nameInput.addEventListener('input', function() {
        if (!slugInput.value) { // Chỉ tạo slug nếu slug đang trống
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '') // Loại bỏ ký tự đặc biệt
                .replace(/\s+/g, '-') // Thay khoảng trắng bằng dấu gạch ngang
                .replace(/-+/g, '-') // Loại bỏ dấu gạch ngang liên tiếp
                .replace(/^-|-$/g, ''); // Loại bỏ dấu gạch ngang ở đầu và cuối
            slugInput.value = slug;
        }
    });
    
    // Đếm ký tự trong mô tả
    function updateCharCount() {
        const currentLength = descriptionInput.value.length;
        charCount.textContent = `${currentLength}/800`;
        
        if (currentLength > 700) {
            charCount.className = 'text-warning ms-2';
        } else if (currentLength > 600) {
            charCount.className = 'text-info ms-2';
        } else {
            charCount.className = 'text-muted ms-2';
        }
    }
    
    descriptionInput.addEventListener('input', updateCharCount);
    updateCharCount(); // Cập nhật lần đầu
});
</script>
@endsection
