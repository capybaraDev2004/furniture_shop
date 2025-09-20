@extends('layouts.admin')

@section('title', 'Thống kê đánh giá theo sản phẩm')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-chart-bar text-info"></i> Thống kê đánh giá theo sản phẩm</h1>
            <p class="text-muted mb-0">Xem tổng quan đánh giá của từng sản phẩm</p>
        </div>
        <div>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-boxes fa-2x text-primary"></i>
                    </div>
                    <h4 class="mb-1">{{ $products->count() }}</h4>
                    <p class="text-muted mb-0">Sản phẩm có đánh giá</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-star fa-2x text-success"></i>
                    </div>
                    <h4 class="mb-1">{{ $products->sum('total_reviews') }}</h4>
                    <p class="text-muted mb-0">Tổng đánh giá</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-check-circle fa-2x text-warning"></i>
                    </div>
                    <h4 class="mb-1">{{ $products->sum('approved_reviews') }}</h4>
                    <p class="text-muted mb-0">Đánh giá đã duyệt</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                    <h4 class="mb-1">{{ number_format($products->avg('avg_rating'), 1) }}</h4>
                    <p class="text-muted mb-0">Điểm TB chung</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng thống kê -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center">Tổng đánh giá</th>
                            <th class="text-center">Đã duyệt</th>
                            <th class="text-center">Chờ duyệt</th>
                            <th class="text-center">Điểm TB</th>
                            <th class="text-center">Phân bố điểm</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $product->image ?? '/images/no-image.png' }}" 
                                         alt="{{ $product->name }}" 
                                         class="me-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold">{{ $product->name }}</div>
                                        <small class="text-muted">ID: {{ $product->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary fs-6">{{ $product->total_reviews }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success fs-6">{{ $product->approved_reviews }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning fs-6">{{ $product->total_reviews - $product->approved_reviews }}</span>
                            </td>
                            <td class="text-center">
                                @if($product->avg_rating)
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="rating-display me-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= round($product->avg_rating) ? 'active' : '' }}">★</span>
                                            @endfor
                                        </div>
                                        <span class="fw-bold">{{ number_format($product->avg_rating, 1) }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">Chưa có</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $ratingDistribution = $product->reviews()
                                        ->selectRaw('rating, COUNT(*) as count')
                                        ->groupBy('rating')
                                        ->pluck('count', 'rating')
                                        ->toArray();
                                @endphp
                                <div class="rating-distribution">
                                    @for($i = 5; $i >= 1; $i--)
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="me-2">{{ $i }}★</span>
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar" 
                                                     style="width: {{ isset($ratingDistribution[$i]) ? ($ratingDistribution[$i] / $product->total_reviews * 100) : 0 }}%"></div>
                                            </div>
                                            <span class="ms-2 small">{{ $ratingDistribution[$i] ?? 0 }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.reviews.product-reviews', $product->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Xem đánh giá
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.rating-display .star {
    font-size: 1rem;
    color: #ddd;
}

.rating-display .star.active {
    color: #ffc107;
}

.rating-distribution {
    min-width: 150px;
}

.progress-bar {
    background-color: #ffc107;
}
</style>
@endsection
