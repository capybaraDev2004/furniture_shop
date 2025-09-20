@extends('layouts.app')

@section('title', $product->name . ' - Chi tiết sản phẩm')

@section('content')
<div class="container-fluid px-0">
  <!-- Breadcrumb đẹp mắt -->
  <nav aria-label="breadcrumb" class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="{{ route('shop.home') }}">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="{{ route('shop.home') }}#products">Sản phẩm</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
  </nav>

  <!-- Khối thông tin sản phẩm -->
  <div class="row g-4 align-items-start">
    <!-- Gallery ảnh -->
    <div class="col-lg-6">
      <div class="bg-white rounded-4 shadow-sm p-3">
        <div class="position-relative rounded-3 overflow-hidden" style="height: 480px; background:#f8fafc">
          <img src="{{ $product->image ?: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1000&q=80' }}"
               alt="{{ $product->name }}" class="w-100 h-100" style="object-fit:cover">
          @if($product->has_discount)
          <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill px-3 py-2">
            <i class="fas fa-fire me-1"></i>-{{ $product->discount_percentage }}%
          </span>
          @endif
        </div>
      </div>
    </div>

    <!-- Thông tin chi tiết -->
    <div class="col-lg-6">
      <div class="bg-white rounded-4 shadow-sm p-4">
        <div class="d-flex align-items-center mb-2">
          <span class="badge bg-primary-subtle text-primary me-2">{{ $product->category->name ?? 'Danh mục khác' }}</span>
          @if($product->stock > 0)
            <span class="badge bg-success-subtle text-success"><i class="fas fa-check-circle me-1"></i> Còn hàng ({{ $product->stock }})</span>
          @else
            <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> Hết hàng</span>
          @endif
        </div>

        <h1 class="h3 fw-bold mb-3">{{ $product->name }}</h1>

        <!-- Giá -->
        <div class="mb-4">
          @if($product->has_discount)
            <div class="d-flex align-items-end gap-3">
              <div class="text-primary fw-bold" style="font-size:2rem">{{ number_format($product->current_price) }} VNĐ</div>
              <div class="text-muted text-decoration-line-through">{{ number_format($product->original_price) }} VNĐ</div>
            </div>
          @else
            <div class="text-primary fw-bold" style="font-size:2rem">{{ number_format($product->current_price) }} VNĐ</div>
          @endif
        </div>

        <!-- Mô tả -->
        <div class="mb-4 text-muted" style="line-height:1.8">{!! nl2br(e($product->description)) !!}</div>

        <!-- Hành động -->
        <div class="d-flex flex-column flex-sm-row gap-3">
          @if($product->stock > 0)
            @auth
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2 align-items-center">
              @csrf
              <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:110px">
              <button type="submit" class="btn btn-success px-4 py-2 rounded-pill fw-bold">
                <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ
              </button>
              <form action="{{ route('favorites.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill" title="{{ $isFavorited ? 'Đã yêu thích' : 'Thêm vào yêu thích' }}" style="width:52px"><i class="fas fa-heart"></i></button>
              </form>
            </form>
            @else
            <div class="d-flex gap-2">
              <input type="number" value="1" min="1" class="form-control" style="max-width:110px" disabled>
              <button type="button" class="btn btn-success px-4 py-2 rounded-pill fw-bold js-requires-auth" data-requires-auth="true">
                <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ
              </button>
              <button type="button" class="btn btn-outline-danger rounded-pill js-requires-auth" data-requires-auth="true" title="Thêm vào yêu thích" style="width:52px"><i class="fas fa-heart"></i></button>
            </div>
            @endauth
          @endif

          <a href="#policy" class="btn btn-outline-secondary rounded-pill px-4"><i class="fas fa-shield-alt me-2"></i>Chính sách</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Chính sách, thông số -->
  <div id="policy" class="row g-4 mt-1">
    <div class="col-lg-4">
      <div class="bg-white rounded-4 shadow-sm p-4 h-100">
        <h5 class="fw-bold mb-3"><i class="fas fa-truck me-2"></i>Vận chuyển</h5>
        <p class="text-muted mb-0">Miễn phí giao hàng nội thành. Lắp đặt trong 24-72h tuỳ khu vực.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="bg-white rounded-4 shadow-sm p-4 h-100">
        <h5 class="fw-bold mb-3"><i class="fas fa-shield-heart me-2"></i>Bảo hành</h5>
        <p class="text-muted mb-0">Bảo hành 5 năm phần khung, 12 tháng phụ kiện, 1 đổi 1 trong 30 ngày.</p>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="bg-white rounded-4 shadow-sm p-4 h-100">
        <h5 class="fw-bold mb-3"><i class="fas fa-credit-card me-2"></i>Thanh toán</h5>
        <p class="text-muted mb-0">Hỗ trợ chuyển khoản, thẻ, COD. Trả góp 0% qua đối tác.</p>
      </div>
    </div>
  </div>

  <!-- Phần đánh giá sản phẩm -->
  <div class="mt-5">
    <div class="bg-white rounded-4 shadow-sm p-4">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="fw-bold mb-0">
          <i class="fas fa-star text-warning me-2"></i>
          Đánh giá sản phẩm
        </h3>
        @if($totalReviews > 0)
          <div class="d-flex align-items-center">
            <div class="me-3">
              <div class="d-flex align-items-center">
                @for($i = 1; $i <= 5; $i++)
                  @if($i <= floor($averageRating))
                    <i class="fas fa-star text-warning me-1"></i>
                  @elseif($i - 0.5 <= $averageRating)
                    <i class="fas fa-star-half-alt text-warning me-1"></i>
                  @else
                    <i class="far fa-star text-warning me-1"></i>
                  @endif
                @endfor
                <span class="fw-bold ms-2">{{ number_format($averageRating, 1) }}</span>
              </div>
              <small class="text-muted">Dựa trên {{ $totalReviews }} đánh giá</small>
            </div>
          </div>
        @endif
      </div>

      @if($totalReviews > 0)
        <!-- Danh sách đánh giá -->
        <div class="reviews-list">
          @foreach($reviews as $review)
            <div class="review-item border-bottom pb-3 mb-3">
              <div class="d-flex align-items-start">
                <div class="review-avatar me-3">
                  <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-user"></i>
                  </div>
                </div>
                <div class="review-content flex-grow-1">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                      <h6 class="fw-bold mb-1">{{ $review->user->name ?? 'Khách hàng' }}</h6>
                      <div class="d-flex align-items-center">
                        @for($i = 1; $i <= 5; $i++)
                          @if($i <= $review->rating)
                            <i class="fas fa-star text-warning me-1" style="font-size: 0.9rem;"></i>
                          @else
                            <i class="far fa-star text-warning me-1" style="font-size: 0.9rem;"></i>
                          @endif
                        @endfor
                        <span class="badge bg-success-subtle text-success ms-2">{{ $review->rating_text }}</span>
                      </div>
                    </div>
                    <small class="text-muted">{{ $review->created_at->format('d/m/Y') }}</small>
                  </div>
                  @if($review->comment)
                    <p class="text-muted mb-0" style="line-height: 1.6;">{{ $review->comment }}</p>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- Không có đánh giá -->
        <div class="text-center py-5">
          <div class="text-muted mb-3">
            <i class="fas fa-star" style="font-size: 3rem; opacity: 0.3;"></i>
          </div>
          <h5 class="text-muted mb-2">Chưa có đánh giá nào</h5>
          <p class="text-muted mb-0">Hãy là người đầu tiên đánh giá sản phẩm này!</p>
        </div>
      @endif
    </div>
  </div>

  <!-- Sản phẩm liên quan -->
  <div class="mt-5">
    <h3 class="fw-bold mb-4">Sản phẩm liên quan</h3>
    <div class="row g-4">
      @forelse($relatedProducts as $rp)
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
          <a href="{{ route('shop.product.show', $rp->id) }}" class="text-decoration-none">
            <div class="ratio ratio-4x3 bg-light">
              <img src="{{ $rp->image ?: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=600&q=80' }}" class="w-100 h-100" style="object-fit:cover" alt="{{ $rp->name }}">
            </div>
            <div class="p-3">
              <div class="text-dark fw-semibold mb-1" style="min-height:2.5rem">{{ $rp->name }}</div>
              <div class="text-primary fw-bold">{{ number_format($rp->current_price) }} VNĐ</div>
            </div>
          </a>
        </div>
      </div>
      @empty
      <div class="col-12"><div class="text-muted">Chưa có sản phẩm liên quan.</div></div>
      @endforelse
    </div>
  </div>
</div>

<style>
  /* Tinh chỉnh giao diện trang chi tiết - tránh màu tím, ưu tiên xanh, cam, xám */
  .badge.bg-primary-subtle { background:#eaf2ff !important; color:#1d4ed8 !important; }
  .btn-outline-secondary:hover { background:#f1f5f9; }
  
  /* CSS cho phần đánh giá */
  .reviews-list {
    max-height: 600px;
    overflow-y: auto;
  }
  
  .review-item:last-child {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
  }
  
  .review-avatar {
    flex-shrink: 0;
  }
  
  .review-content {
    min-width: 0;
  }
  
  .badge.bg-success-subtle {
    background: #d1fae5 !important;
    color: #059669 !important;
  }
  
  /* Hiệu ứng hover cho đánh giá */
  .review-item:hover {
    background-color: #f8fafc;
    border-radius: 8px;
    padding: 1rem;
    margin: 0 -1rem 1rem -1rem;
    transition: all 0.3s ease;
  }
  
  /* Responsive cho mobile */
  @media (max-width: 768px) {
    .reviews-list {
      max-height: 400px;
    }
    
    .review-item {
      padding: 0.75rem 0;
    }
    
    .review-avatar div {
      width: 40px !important;
      height: 40px !important;
    }
    
    .review-item:hover {
      margin: 0 -0.75rem 0.75rem -0.75rem;
      padding: 0.75rem;
    }
  }
</style>
@endsection


