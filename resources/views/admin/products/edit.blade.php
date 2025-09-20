@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm
            </h1>
            <p class="text-muted">Cập nhật thông tin sản phẩm "{{ $product->name }}"</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
            </a>
        </div>
    </div>

    <!-- Thông báo thành công -->
    <div id="successAlert" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Thành công!</strong> Sản phẩm đã được cập nhật thành công.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" id="productForm">
                        @csrf
                        @method('PUT')
                        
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
                                           value="{{ old('name', $product->name) }}" 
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
                                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                                               value="{{ old('original_price', $product->original_price) }}" 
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
                                               value="{{ old('discounted_price', $product->discounted_price) }}" 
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
                                           value="{{ old('stock', $product->stock) }}" 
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
                                      placeholder="Nhập mô tả chi tiết về sản phẩm...">{{ old('description', $product->description) }}</textarea>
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
                                   value="{{ old('image', $product->image) }}" 
                                   placeholder="https://example.com/image.jpg">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Nhập URL ảnh từ internet hoặc để trống</small>
                            
                            <!-- Hiển thị ảnh ngay khi nhập link -->
                            <div id="imagePreviewContainer" class="mt-3" style="display: none;">
                                <label class="form-label fw-bold text-success">
                                    <i class="fas fa-eye me-2"></i>Xem trước ảnh:
                                </label>
                                <div class="image-preview-live">
                                    <img id="liveImagePreview" 
                                         src="" 
                                         alt="Preview" 
                                         class="img-fluid rounded border"
                                         style="max-height: 200px; width: auto;">
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-link me-1"></i>
                                            <span id="imageUrlText"></span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg" id="submitBtn">
                                <i class="fas fa-save me-2"></i>Cập nhật sản phẩm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Thông tin hiện tại -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Thông tin hiện tại
                    </h6>
                </div>
                <div class="card-body">
                    <div class="current-info">
                        <!-- Ảnh hiện tại -->
                        <div class="current-image mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-image me-2"></i>Ảnh hiện tại:
                            </label>
                            <div class="image-preview">
                                @if($product->image)
                                    <img src="{{ $product->image }}" 
                                         alt="{{ $product->name }}" 
                                         class="img-fluid rounded"
                                         onerror="this.src='{{ asset('images/no-image.png') }}'">
                                @else
                                    <div class="no-image-placeholder">
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                        <p class="text-muted mt-2">Chưa có ảnh</p>
                                    </div>
                                @endif
                            </div>
                            @if($product->image)
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-link me-1"></i>
                                    {{ Str::limit($product->image, 50) }}
                                </small>
                            @endif
                        </div>

                        <!-- Thông tin cơ bản -->
                        <div class="info-section mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar me-2"></i>Ngày tạo:
                            </label>
                            <p class="text-muted mb-1">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div class="info-section mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-clock me-2"></i>Cập nhật lần cuối:
                            </label>
                            <p class="text-muted mb-1">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <!-- Thống kê nhanh -->
                        <div class="stats-section">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-chart-bar me-2"></i>Thống kê nhanh
                            </h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="stat-card bg-primary text-white">
                                        <small>Giá gốc</small>
                                        <div class="stat-value">{{ number_format($product->original_price, 0, ',', '.') }}₫</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-card {{ $product->discounted_price ? 'bg-success' : 'bg-secondary' }} text-white">
                                        <small>{{ $product->discounted_price ? 'Giá giảm' : 'Không giảm giá' }}</small>
                                        <div class="stat-value">
                                            @if($product->discounted_price)
                                                {{ number_format($product->discounted_price, 0, ',', '.') }}₫
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-card {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} text-white">
                                        <small>Tồn kho</small>
                                        <div class="stat-value">{{ $product->stock ?? 0 }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-card {{ $product->discount_percentage ? 'bg-warning' : 'bg-secondary' }} text-white">
                                        <small>Giảm giá</small>
                                        <div class="stat-value">
                                            @if($product->discount_percentage)
                                                -{{ $product->discount_percentage }}%
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                            <img id="previewImage" 
                                 src="{{ $product->image ?: asset('images/no-image.png') }}" 
                                 alt="Preview" 
                                 class="img-fluid rounded">
                        </div>
                        <div class="preview-info">
                            <h5 id="previewName" class="text-muted">{{ $product->name }}</h5>
                            <div class="price-info mb-2">
                                <span id="previewOriginalPrice" class="text-decoration-line-through text-muted">
                                    {{ number_format($product->original_price, 0, ',', '.') }}₫
                                </span>
                                <span id="previewDiscountedPrice" class="fw-bold text-danger ms-2">
                                    @if($product->discounted_price)
                                        {{ number_format($product->discounted_price, 0, ',', '.') }}₫
                                    @else
                                        {{ number_format($product->original_price, 0, ',', '.') }}₫
                                    @endif
                                </span>
                            </div>
                            <div class="category-info">
                                <span id="previewCategory" class="badge bg-info">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lưu ý -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-exclamation-triangle me-2"></i>Lưu ý
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <strong>Ảnh:</strong> Chỉ cần nhập link ảnh từ internet
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <strong>Link ảnh:</strong> Phải bắt đầu bằng http:// hoặc https://
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <strong>Giá giảm:</strong> Phải nhỏ hơn giá gốc
                        </li>
                        <li>
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <strong>Để trống:</strong> Nếu không muốn thay đổi thông tin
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

.btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    border: none;
    color: white;
}

.btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
}

/* Current info styling */
.current-info .form-label {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.image-preview {
    border: 2px solid #e3e6f0;
    border-radius: 0.5rem;
    overflow: hidden;
    background: #f8f9fa;
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-preview img {
    max-width: 100%;
    max-height: 150px;
    object-fit: cover;
}

.no-image-placeholder {
    text-align: center;
    padding: 2rem;
    color: #6c757d;
}

.info-section {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
}

.info-section p {
    margin-bottom: 0;
    font-weight: 500;
}

/* Stats cards */
.stats-section {
    margin-top: 1.5rem;
}

.stat-card {
    padding: 0.75rem;
    border-radius: 0.5rem;
    text-align: center;
    min-height: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.stat-card small {
    font-size: 0.75rem;
    opacity: 0.9;
}

.stat-value {
    font-size: 1rem;
    font-weight: bold;
    margin-top: 0.25rem;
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

/* Live image preview */
.image-preview-live {
    text-align: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
    border: 2px dashed #28a745;
}

.image-preview-live img {
    border: 2px solid #28a745;
    border-radius: 0.5rem;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
}

/* Alert styling */
.alert {
    border-radius: 0.75rem;
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.alert-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.alert-success .btn-close {
    filter: invert(1);
}

/* Responsive */
@media (max-width: 768px) {
    .col-lg-4 {
        margin-top: 2rem;
    }
    
    .stat-card {
        margin-bottom: 0.5rem;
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
    const stockInput = document.getElementById('stock');
    const descriptionInput = document.getElementById('description');
    const imageInput = document.getElementById('image');
    
    // Preview elements
    const previewName = document.getElementById('previewName');
    const previewImage = document.getElementById('previewImage');
    const previewOriginalPrice = document.getElementById('previewOriginalPrice');
    const previewDiscountedPrice = document.getElementById('previewDiscountedPrice');
    const previewCategory = document.getElementById('previewCategory');
    
    // Live image preview elements
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const liveImagePreview = document.getElementById('liveImagePreview');
    const imageUrlText = document.getElementById('imageUrlText');
    
    // Success alert
    const successAlert = document.getElementById('successAlert');
    const submitBtn = document.getElementById('submitBtn');
    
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
        
        // Show/hide original price based on discounted price
        if (this.value) {
            previewOriginalPrice.style.display = 'inline';
        } else {
            previewOriginalPrice.style.display = 'none';
        }
    });
    
    // Live image preview khi nhập URL
    imageInput.addEventListener('input', function() {
        const imageUrl = this.value.trim();
        
        if (imageUrl && isValidUrl(imageUrl)) {
            // Hiển thị container preview
            imagePreviewContainer.style.display = 'block';
            
            // Cập nhật ảnh preview
            liveImagePreview.src = imageUrl;
            imageUrlText.textContent = imageUrl;
            
            // Xử lý lỗi ảnh
            liveImagePreview.onerror = function() {
                this.src = '{{ asset("images/no-image.png") }}';
                imageUrlText.innerHTML = '<span class="text-danger">Không thể tải ảnh từ URL này</span>';
            };
            
            // Xử lý thành công
            liveImagePreview.onload = function() {
                imageUrlText.innerHTML = '<span class="text-success">✓ Ảnh tải thành công</span>';
            };
            
            // Cập nhật preview bên phải
            previewImage.src = imageUrl;
        } else {
            // Ẩn container preview nếu không có URL hợp lệ
            imagePreviewContainer.style.display = 'none';
            
            // Reset preview bên phải về ảnh mặc định
            previewImage.src = '{{ asset("images/no-image.png") }}';
        }
    });
    
    // Kiểm tra URL hợp lệ
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
    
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
    
    // Form validation và xử lý submit
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Ngăn form submit mặc định
        
        const originalPrice = parseFloat(originalPriceInput.value) || 0;
        const discountedPrice = parseFloat(discountedPriceInput.value) || 0;
        
        if (discountedPrice > 0 && discountedPrice >= originalPrice) {
            alert('Giá giảm phải nhỏ hơn giá gốc!');
            discountedPriceInput.focus();
            return false;
        }
        
        // Disable nút submit để tránh spam
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang cập nhật...';
        
        // Submit form bằng AJAX
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            // Kiểm tra response status
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Hiển thị thông báo thành công
                successAlert.style.display = 'block';
                successAlert.classList.add('show');
                
                // Scroll lên đầu trang để hiển thị thông báo
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
                // Cập nhật tất cả thông tin với dữ liệu mới
                updateAllInformation(data.product);
                
                // Ẩn thông báo sau 5 giây
                setTimeout(() => {
                    successAlert.classList.remove('show');
                    setTimeout(() => {
                        successAlert.style.display = 'none';
                    }, 300);
                }, 5000);
                
            } else {
                // Hiển thị lỗi nếu có
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const input = document.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = input.parentNode.querySelector('.invalid-feedback');
                            if (feedback) {
                                feedback.textContent = data.errors[field][0];
                            }
                        }
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi cập nhật sản phẩm. Vui lòng thử lại!');
        })
        .finally(() => {
            // Re-enable nút submit
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Cập nhật sản phẩm';
        });
    });
    
    // Cập nhật tất cả thông tin với dữ liệu mới
    function updateAllInformation(product) {
        // Cập nhật preview bên phải
        previewName.textContent = product.name;
        previewImage.src = product.image || '{{ asset("images/no-image.png") }}';
        
        // Cập nhật giá
        const originalPrice = parseInt(product.original_price).toLocaleString('vi-VN');
        const discountedPrice = product.discounted_price ? parseInt(product.discounted_price).toLocaleString('vi-VN') : originalPrice;
        
        previewOriginalPrice.textContent = originalPrice + '₫';
        previewDiscountedPrice.textContent = discountedPrice + '₫';
        
        if (product.discounted_price) {
            previewOriginalPrice.style.display = 'inline';
        } else {
            previewOriginalPrice.style.display = 'none';
        }
        
        // Cập nhật category
        if (product.category) {
            previewCategory.textContent = product.category.name;
        }
        
        // Cập nhật thông tin hiện tại bên phải
        updateCurrentInfo(product);
        
        // Cập nhật thống kê nhanh
        updateQuickStats(product);
        
        // Ẩn live image preview
        imagePreviewContainer.style.display = 'none';
        
        // Cập nhật ngày cập nhật cuối
        const now = new Date();
        const formattedDate = now.toLocaleDateString('vi-VN') + ' ' + now.toLocaleTimeString('vi-VN', {hour: '2-digit', minute: '2-digit'});
        
        // Tìm và cập nhật ngày cập nhật cuối
        const lastUpdatedElement = document.querySelector('.info-section:nth-child(2) p');
        if (lastUpdatedElement) {
            lastUpdatedElement.textContent = formattedDate;
        }
    }
    
    // Cập nhật thông tin hiện tại
    function updateCurrentInfo(product) {
        // Cập nhật ảnh hiện tại
        const currentImageContainer = document.querySelector('.current-image .image-preview');
        if (currentImageContainer) {
            if (product.image) {
                currentImageContainer.innerHTML = `<img src="${product.image}" alt="${product.name}" class="img-fluid rounded" onerror="this.src='{{ asset('images/no-image.png') }}'">`;
                
                // Cập nhật URL ảnh bên dưới
                const imageUrlElement = currentImageContainer.nextElementSibling;
                if (imageUrlElement) {
                    imageUrlElement.innerHTML = `<i class="fas fa-link me-1"></i>${product.image.length > 50 ? product.image.substring(0, 50) + '...' : product.image}`;
                    imageUrlElement.style.display = 'block';
                }
            } else {
                currentImageContainer.innerHTML = `
                    <div class="no-image-placeholder">
                        <i class="fas fa-image fa-2x text-muted"></i>
                        <p class="text-muted mt-2">Chưa có ảnh</p>
                    </div>
                `;
                
                // Ẩn URL ảnh
                const imageUrlElement = currentImageContainer.nextElementSibling;
                if (imageUrlElement) {
                    imageUrlElement.style.display = 'none';
                }
            }
        }
    }
    
    // Cập nhật thống kê nhanh
    function updateQuickStats(product) {
        // Cập nhật giá gốc
        const originalPriceStat = document.querySelector('.stat-card.bg-primary .stat-value');
        if (originalPriceStat) {
            originalPriceStat.textContent = parseInt(product.original_price).toLocaleString('vi-VN') + '₫';
        }
        
        // Cập nhật giá giảm
        const discountedPriceStat = document.querySelector('.stat-card:nth-child(2) .stat-value');
        if (discountedPriceStat) {
            if (product.discounted_price) {
                discountedPriceStat.textContent = parseInt(product.discounted_price).toLocaleString('vi-VN') + '₫';
                discountedPriceStat.parentElement.className = 'stat-card bg-success text-white';
                discountedPriceStat.previousElementSibling.textContent = 'Giá giảm';
            } else {
                discountedPriceStat.textContent = '-';
                discountedPriceStat.parentElement.className = 'stat-card bg-secondary text-white';
                discountedPriceStat.previousElementSibling.textContent = 'Không giảm giá';
            }
        }
        
        // Cập nhật tồn kho
        const stockStat = document.querySelector('.stat-card:nth-child(3) .stat-value');
        if (stockStat) {
            stockStat.textContent = product.stock || 0;
            stockStat.parentElement.className = `stat-card ${product.stock > 0 ? 'bg-success' : 'bg-danger'} text-white`;
        }
        
        // Cập nhật phần trăm giảm giá
        const discountStat = document.querySelector('.stat-card:nth-child(4) .stat-value');
        if (discountStat) {
            if (product.discount_percentage) {
                discountStat.textContent = `-${product.discount_percentage}%`;
                discountStat.parentElement.className = 'stat-card bg-warning text-white';
            } else {
                discountStat.textContent = '-';
                discountStat.parentElement.className = 'stat-card bg-secondary text-white';
            }
        }
    }
    
    // Initialize preview với giá trị hiện tại
    if (nameInput.value) previewName.textContent = nameInput.value;
    if (imageInput.value) {
        previewImage.src = imageInput.value;
        // Hiển thị live preview nếu có ảnh
        imageInput.dispatchEvent(new Event('input'));
    }
    
    // Show/hide original price initially
    if (discountedPriceInput.value) {
        previewOriginalPrice.style.display = 'inline';
    } else {
        previewOriginalPrice.style.display = 'none';
    }
});
</script>
@endsection