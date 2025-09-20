@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-star text-warning"></i> Quản lý đánh giá</h1>
            <p class="text-muted mb-0">Duyệt và quản lý đánh giá sản phẩm từ khách hàng</p>
        </div>
        <div>
            <a href="{{ route('admin.reviews.product-stats') }}" class="btn btn-outline-info me-2">
                <i class="fas fa-chart-bar"></i> Thống kê theo sản phẩm
            </a>
        </div>
    </div>

    <!-- Bộ lọc -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="product_id" class="form-label">Sản phẩm</label>
                    <select class="form-select" id="product_id" name="product_id">
                        <option value="">Tất cả sản phẩm</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Trạng thái</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tất cả</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="rating" class="form-label">Điểm đánh giá</label>
                    <select class="form-select" id="rating" name="rating">
                        <option value="">Tất cả</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 sao</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 sao</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 sao</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 sao</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 sao</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter"></i> Lọc
                    </button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-refresh"></i> Reset
                    </a>
                </div>
            </form>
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
                            <th>Sản phẩm</th>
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
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review->product->image ?? '/images/no-image.png' }}" 
                                         alt="{{ $review->product->name }}" 
                                         class="me-2" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold">{{ $review->product->name }}</div>
                                        <small class="text-muted">ID: {{ $review->product->id }}</small>
                                    </div>
                                </div>
                            </td>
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
                                    <div class="comment-preview" style="max-width: 200px;">
                                        {{ Str::limit($review->comment, 100) }}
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
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-star fa-2x mb-3"></i>
                                <div>Không có đánh giá nào</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->appends(request()->query())->links() }}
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

.comment-preview {
    word-wrap: break-word;
}
</style>
@endsection
