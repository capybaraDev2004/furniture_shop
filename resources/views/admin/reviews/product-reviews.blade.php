@extends('layouts.admin')

@section('title', 'Đánh giá sản phẩm: ' . $product->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-star text-warning"></i> Đánh giá sản phẩm</h1>
            <p class="text-muted mb-0">{{ $product->name }}</p>
        </div>
        <div>
            <a href="{{ route('admin.reviews.product-stats') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="{{ $product->image ?? '/images/no-image.png' }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded"
                         style="max-height: 120px; object-fit: cover;">
                </div>
                <div class="col-md-6">
                    <h4 class="mb-2">{{ $product->name }}</h4>
                    <p class="text-muted mb-2">{{ Str::limit($product->description, 200) }}</p>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Giá: <strong>{{ number_format($product->current_price, 0, ',', '.') }} VNĐ</strong></span>
                        @if($product->has_discount)
                            <span class="badge bg-danger">{{ $product->discount_percentage }}% OFF</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border-end">
                                <h5 class="mb-1 text-primary">{{ $product->reviews_count }}</h5>
                                <small class="text-muted">Tổng đánh giá</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <h5 class="mb-1 text-success">{{ number_format($product->average_rating, 1) }}</h5>
                                <small class="text-muted">Điểm TB</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="rating-display">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= round($product->average_rating) ? 'active' : '' }}">★</span>
                                @endfor
                            </div>
                            <small class="text-muted">Đánh giá</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danh sách đánh giá -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Điểm</th>
                            <th>Nội dung</th>
                            <th>Đơn hàng</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $review->user->name }}</div>
                                    <small class="text-muted">{{ $review->user->email }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rating-display me-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="star {{ $i <= $review->rating ? 'active' : '' }}">★</span>
                                        @endfor
                                    </div>
                                    <span class="badge bg-secondary">{{ $review->rating }}/5</span>
                                </div>
                            </td>
                            <td>
                                @if($review->comment)
                                    <div class="comment-content" style="max-width: 300px;">
                                        {{ $review->comment }}
                                    </div>
                                @else
                                    <span class="text-muted">Không có nhận xét</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $review->order->id) }}" class="text-decoration-none">
                                    Đơn #{{ $review->order->id }}
                                </a>
                            </td>
                            <td>
                                @if($review->is_approved)
                                    <span class="badge bg-success">Đã duyệt</span>
                                @else
                                    <span class="badge bg-warning">Chờ duyệt</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <div>{{ $review->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $review->created_at->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.reviews.show', $review->id) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(!$review->is_approved)
                                        <form method="POST" action="{{ route('admin.reviews.approve', $review->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" 
                                                    title="Duyệt đánh giá"
                                                    onclick="return confirm('Bạn chắc chắn muốn duyệt đánh giá này?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reviews.reject', $review->id) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    title="Từ chối đánh giá"
                                                    onclick="return confirm('Bạn chắc chắn muốn từ chối đánh giá này?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-star fa-2x mb-3"></i>
                                <div>Sản phẩm này chưa có đánh giá nào</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.rating-display .star {
    font-size: 1.2rem;
    color: #ddd;
}

.rating-display .star.active {
    color: #ffc107;
}

.comment-content {
    word-wrap: break-word;
    line-height: 1.4;
}
</style>
@endsection
