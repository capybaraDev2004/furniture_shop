@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus me-2"></i>Thêm sản phẩm mới
            </h1>
            <p class="text-muted">Tạo sản phẩm mới cho hệ thống</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Thông tin sản phẩm
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.products.store') }}" method="POST" id="productForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-tag me-2"></i>Tên sản phẩm <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="Nhập tên sản phẩm"
                                           required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label fw-bold">
                                        <i class="fas fa-folder me-2"></i>Danh mục <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                            id="category_id" 
                                            name="category_id" 
                                            required>
                                        <option value="">Chọn danh mục</option>
                                    @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="original_price" class="form-label fw-bold">
                                        <i class="fas fa-dollar-sign me-2"></i>Giá gốc <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('original_price') is-invalid @enderror" 
                                               id="original_price" 
                                               name="original_price" 
                                               value="{{ old('original_price') }}" 
                                               placeholder="0"
                                               min="0"
                                               step="1000"
                                               required>
                                        <span class="input-group-text">₫</span>
                                    </div>
                                    @error('original_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="discounted_price" class="form-label fw-bold">
                                        <i class="fas fa-percentage me-2"></i>Giá giảm
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('discounted_price') is-invalid @enderror" 
                                               id="discounted_price" 
                                               name="discounted_price" 
                                               value="{{ old('discounted_price') }}" 
                                               placeholder="0"
                                               min="0"
                                               step="1000">
                                        <span class="input-group-text">₫</span>
                                    </div>
                                    @error('discounted_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Để trống nếu không có giảm giá</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="stock" class="form-label fw-bold">
                                        <i class="fas fa-boxes me-2"></i>Tồn kho
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('stock') is-invalid @enderror" 
                                           id="stock" 
                                           name="stock" 
                                           value="{{ old('stock', 0) }}" 
                                           placeholder="0"
                                           min="0"
                                           step="1">
                                    @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                </div>
                            </div>
                            </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-2"></i>Mô tả sản phẩm
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Nhập mô tả chi tiết về sản phẩm...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-bold">
                                <i class="fas fa-image me-2"></i>URL ảnh sản phẩm
                            </label>
                            <input type="url" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   id="image" 
                                   name="image" 
                                   value="{{ old('image') }}" 
                                   placeholder="https://example.com/image.jpg">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Nhập URL ảnh từ internet hoặc để trống</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Lưu sản phẩm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Preview sản phẩm -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-eye me-2"></i>Xem trước
                    </h6>
                </div>
                <div class="card-body">
                    <div class="product-preview">
                        <div class="preview-image mb-3">
                            <img id="previewImage" src="{{ asset('images/no-image.png') }}" 
                                 alt="Preview" class="img-fluid rounded">
                        </div>
                        <div class="preview-info">
                            <h5 id="previewName" class="text-muted">Tên sản phẩm</h5>
                            <div class="price-info mb-2">
                                <span id="previewOriginalPrice" class="text-decoration-line-through text-muted">0₫</span>
                                <span id="previewDiscountedPrice" class="fw-bold text-danger ms-2">0₫</span>
                            </div>
                            <div class="category-info">
                                <span id="previewCategory" class="badge bg-info">Danh mục</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hướng dẫn -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-question-circle me-2"></i>Hướng dẫn
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Tên sản phẩm:</strong> Đặt tên rõ ràng, dễ hiểu
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Giá gốc:</strong> Giá bán thực tế của sản phẩm
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Giá giảm:</strong> Giá sau khi áp dụng khuyến mãi
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Tồn kho:</strong> Số lượng còn lại trong kho
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            <strong>Ảnh:</strong> Sử dụng URL ảnh chất lượng cao
                        </li>
                    </ul>
                </div>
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

/* Form styling */
.form-label {
    color: #2c3e50;
    font-weight: 600;
}

.form-control, .form-select {
    border: 2px solid #e3e6f0;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-1px);
}

.input-group-text {
    background-color: #f8f9fa;
    border: 2px solid #e3e6f0;
    border-left: none;
    color: #6c757d;
}

/* Buttons */
.btn {
    border-radius: 0.5rem;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
}

/* Product preview */
.product-preview {
    text-align: center;
}

.preview-image {
    position: relative;
    overflow: hidden;
    border-radius: 0.5rem;
    background: #f8f9fa;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preview-image img {
    max-width: 100%;
    max-height: 200px;
    object-fit: cover;
}

.preview-info h5 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.price-info {
    font-size: 1.1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .col-lg-4 {
        margin-top: 2rem;
    }
}

/* Animation */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: slideInUp 0.4s ease-out;
}

/* Validation styling */
.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.invalid-feedback {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('productForm');
    const nameInput = document.getElementById('name');
    const categorySelect = document.getElementById('category_id');
    const originalPriceInput = document.getElementById('original_price');
    const discountedPriceInput = document.getElementById('discounted_price');
    const imageInput = document.getElementById('image');
    
    // Preview elements
    const previewName = document.getElementById('previewName');
    const previewImage = document.getElementById('previewImage');
    const previewOriginalPrice = document.getElementById('previewOriginalPrice');
    const previewDiscountedPrice = document.getElementById('previewDiscountedPrice');
    const previewCategory = document.getElementById('previewCategory');
    
    // Update preview in real-time
    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || 'Tên sản phẩm';
    });
    
    categorySelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        previewCategory.textContent = selectedOption.text || 'Danh mục';
    });
    
    originalPriceInput.addEventListener('input', function() {
        const price = this.value ? parseInt(this.value).toLocaleString('vi-VN') : '0';
        previewOriginalPrice.textContent = price + '₫';
    });
    
    discountedPriceInput.addEventListener('input', function() {
        const price = this.value ? parseInt(this.value).toLocaleString('vi-VN') : '0';
        previewDiscountedPrice.textContent = price + '₫';
        
        // Hide original price if discounted price exists
        if (this.value) {
            previewOriginalPrice.style.display = 'inline';
        } else {
            previewOriginalPrice.style.display = 'none';
        }
    });
    
    imageInput.addEventListener('input', function() {
        if (this.value) {
            previewImage.src = this.value;
            previewImage.onerror = function() {
                this.src = '{{ asset("images/no-image.png") }}';
            };
        } else {
            previewImage.src = '{{ asset("images/no-image.png") }}';
        }
    });
    
    // Auto-calculate discount percentage
    function calculateDiscount() {
        const original = parseFloat(originalPriceInput.value) || 0;
        const discounted = parseFloat(discountedPriceInput.value) || 0;
        
        if (original > 0 && discounted > 0 && discounted < original) {
            const percentage = Math.round(((original - discounted) / original) * 100);
            // You can add a hidden input for discount_percentage if needed
        }
    }
    
    originalPriceInput.addEventListener('input', calculateDiscount);
    discountedPriceInput.addEventListener('input', calculateDiscount);
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const originalPrice = parseFloat(originalPriceInput.value) || 0;
        const discountedPrice = parseFloat(discountedPriceInput.value) || 0;
        
        if (discountedPrice > 0 && discountedPrice >= originalPrice) {
            e.preventDefault();
            alert('Giá giảm phải nhỏ hơn giá gốc!');
            discountedPriceInput.focus();
            return false;
        }
    });
    
    // Initialize preview
    if (nameInput.value) previewName.textContent = nameInput.value;
    if (imageInput.value) previewImage.src = imageInput.value;
});
</script>
@endsection
