@extends('layouts.admin')

@section('title', 'Chỉnh sửa danh mục')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-warning me-2"></i>
                Chỉnh sửa danh mục: {{ $category->name }}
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
                    <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Quay lại
            </a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash me-1"></i>Xóa danh mục
            </button>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Chỉnh sửa thông tin danh mục
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-tag me-1 text-primary"></i>
                                Tên danh mục <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   placeholder="Nhập tên danh mục..."
                                   maxlength="255"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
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
                                      placeholder="Nhập mô tả chi tiết về danh mục...">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-lightbulb me-1 text-info"></i>
                                Mô tả giúp khách hàng hiểu rõ hơn về danh mục này (tối đa 800 ký tự)
                                <span class="text-muted ms-2" id="charCount">{{ strlen(old('description', $category->description)) }}/800</span>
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
                                       value="{{ old('slug', $category->slug) }}" 
                                       maxlength="800"
                                       placeholder="ten-danh-muc">
                            </div>
                            @error('slug')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="fas fa-undo me-1"></i>
                                Khôi phục
                            </button>
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-1"></i>
                                Cập nhật danh mục
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thông tin bổ sung -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Thông tin bổ sung
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID:</strong> {{ $category->id }}</p>
                            <p><strong>Ngày tạo:</strong> {{ $category->created_at ? $category->created_at->format('d/m/Y H:i:s') : 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Ngày cập nhật:</strong> {{ $category->updated_at ? $category->updated_at->format('d/m/Y H:i:s') : 'N/A' }}</p>
                            <p><strong>Số sản phẩm:</strong> {{ $category->products_count ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal xác nhận xóa -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Xác nhận xóa danh mục
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Bạn có chắc chắn muốn xóa danh mục <strong>"{{ $category->name }}"</strong>?
                </p>
                @if($category->products_count > 0)
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        <strong>Cảnh báo:</strong> Danh mục này có {{ $category->products_count }} sản phẩm. 
                        Việc xóa có thể ảnh hưởng đến các sản phẩm liên quan.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Hủy
                </button>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Xóa danh mục
                    </button>
                </form>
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
});
</script>
@endsection
