@extends('layouts.admin')

@section('title', 'Chi tiết đánh giá #' . $review->id)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-star text-warning"></i> Chi tiết đánh giá</h1>
            <p class="text-muted mb-0">ID: {{ $review->id }}</p>
        </div>
        <div>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Thông tin đánh giá -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đánh giá</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Điểm đánh giá:</label>
                                <div class="d-flex align-items-center">
                                    <div class="rating-display me-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="star {{ $i <= $review->rating ? 'active' : '' }}">★</span>
                                        @endfor
                                    </div>
                                    <span class="badge bg-primary fs-6">{{ $review->rating }}/5</span>
                                    <span class="ms-2 text-muted">({{ $review->rating_text }})</span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Trạng thái:</label>
                                <div>
                                    @if($review->is_approved)
                                        <span class="badge bg-success fs-6">Đã duyệt</span>
                                    @else
                                        <span class="badge bg-warning fs-6">Chờ duyệt</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ngày tạo:</label>
                                <div>
                                    {{ $review->created_at->format('d/m/Y H:i:s') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ngày cập nhật:</label>
                                <div>
                                    {{ $review->updated_at->format('d/m/Y H:i:s') }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Thời gian đánh giá:</label>
                                <div>
                                    {{ $review->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($review->comment)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nội dung đánh giá:</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $review->comment }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Thông tin khách hàng -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên:</label>
                        <div>{{ $review->user->name }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email:</label>
                        <div>{{ $review->user->email }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ngày đăng ký:</label>
                        <div>{{ $review->user->created_at->format('d/m/Y') }}</div>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('admin.users.show', $review->user->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Xem profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-box"></i> Thông tin sản phẩm</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ $review->product->image ?? '/images/no-image.png' }}" 
                             alt="{{ $review->product->name }}" 
                             class="img-fluid rounded"
                             style="max-height: 150px; object-fit: cover;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên sản phẩm:</label>
                        <div>{{ $review->product->name }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Giá:</label>
                        <div>{{ number_format($review->product->current_price, 0, ',', '.') }} VNĐ</div>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('admin.products.show', $review->product->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Xem sản phẩm
                        </a>
                    </div>
                </div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mã đơn hàng:</label>
                        <div>#{{ $review->order->id }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Trạng thái:</label>
                        <div>
                            <span class="badge bg-{{ $review->order->status === 'delivered' ? 'success' : 'warning' }}">
                                {{ $review->order->status_label }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tổng tiền:</label>
                        <div>{{ number_format($review->order->total, 0, ',', '.') }} VNĐ</div>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('admin.orders.show', $review->order->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Xem đơn hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thao tác -->
    @if(!$review->is_approved)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="mb-3">Thao tác với đánh giá</h5>
                    <div class="btn-group" role="group">
                        <form method="POST" action="{{ route('admin.reviews.approve', $review->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg" 
                                    onclick="return confirm('Bạn chắc chắn muốn duyệt đánh giá này?')">
                                <i class="fas fa-check"></i> Duyệt đánh giá
                            </button>
                        </form>
                        
                        <form method="POST" action="{{ route('admin.reviews.reject', $review->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-lg" 
                                    onclick="return confirm('Bạn chắc chắn muốn từ chối đánh giá này? Hành động này không thể hoàn tác!')">
                                <i class="fas fa-times"></i> Từ chối đánh giá
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.rating-display .star {
    font-size: 1.5rem;
    color: #ddd;
}

.rating-display .star.active {
    color: #ffc107;
}
</style>
@endsection
