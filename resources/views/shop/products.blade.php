@extends('layouts.app')

@section('title', 'Tất cả sản phẩm')

@section('content')
<div class="container-fluid px-0">
  <!-- Header + Tìm kiếm/Lọc -->
  <div class="bg-white border rounded-3 p-3 p-md-4 shadow-sm mb-4">
    <form method="GET" action="{{ route('shop.products.index') }}" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Từ khoá</label>
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Tìm theo tên, mô tả...">
      </div>
      <div class="col-md-3">
        <label class="form-label">Danh mục</label>
        <select name="cat" class="form-select">
          <option value="">Tất cả</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ (string)$selectedCategoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label">Giá từ (VNĐ)</label>
        <input type="number" min="0" name="min_price" value="{{ $minPrice }}" class="form-control" placeholder="0">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label">Đến (VNĐ)</label>
        <input type="number" min="0" name="max_price" value="{{ $maxPrice }}" class="form-control" placeholder="10000000">
      </div>
      <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-primary rounded-pill"><i class="fas fa-search me-1"></i>Lọc</button>
      </div>
    </form>
  </div>

  <!-- Danh sách sản phẩm -->
  <div class="row g-4">
    @forelse($products as $product)
      <div class="col-6 col-md-4 col-lg-3">
        <div class="product-card bg-white rounded-4 shadow-lg h-100 overflow-hidden border-0">
          <div class="product-image-container position-relative">
            <a href="{{ route('shop.product.show', $product->slug ?? $product->id) }}" class="d-block">
              <img src="{{ $product->image ?: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=600&q=80' }}" class="w-100" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
            </a>
            @if($product->has_discount)
            <div class="discount-badge position-absolute top-0 start-0 m-2">
              <span class="badge bg-danger px-2 py-1 rounded-pill"><i class="fas fa-fire me-1"></i>{{ $product->discount_percentage }}% OFF</span>
            </div>
            @endif
          </div>
          <div class="p-3">
            <a href="{{ route('shop.product.show', $product->slug ?? $product->id) }}" class="text-decoration-none text-dark">
              <div class="fw-semibold mb-1" style="min-height:2.5rem">{{ $product->name }}</div>
            </a>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                @if($product->has_discount)
                  <div class="text-primary fw-bold">{{ number_format($product->current_price) }} VNĐ</div>
                  <small class="text-muted text-decoration-line-through">{{ number_format($product->original_price) }} VNĐ</small>
                @else
                  <div class="text-primary fw-bold">{{ number_format($product->current_price) }} VNĐ</div>
                @endif
              </div>
              <span class="badge bg-primary-subtle text-primary">{{ $product->category->name ?? 'N/A' }}</span>
            </div>
            @if($product->stock > 0)
              <div class="d-flex gap-2">
                @auth
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                  @csrf
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" class="btn btn-success w-100 rounded-pill"><i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ</button>
                </form>
                <form action="{{ route('favorites.add', $product->id) }}" method="POST">
                  @csrf
                  @php $isFav = isset($favoriteIds) && in_array($product->id, $favoriteIds); @endphp
                  <button type="submit" class="btn {{ $isFav ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill" title="{{ $isFav ? 'Đã yêu thích' : 'Thêm vào yêu thích' }}" style="width:52px">
                    <i class="fas fa-heart"></i>
                  </button>
                </form>
                @else
                <button type="button" class="btn btn-success rounded-pill flex-grow-1 js-requires-auth" data-requires-auth="true"><i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ</button>
                <button type="button" class="btn btn-outline-danger rounded-pill js-requires-auth" data-requires-auth="true" title="Thêm vào yêu thích" style="width:52px"><i class="fas fa-heart"></i></button>
                @endauth
              </div>
            @else
              <div class="text-center"><span class="badge bg-danger">Hết hàng</span></div>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12"><div class="text-center text-muted py-5">Không tìm thấy sản phẩm phù hợp.</div></div>
    @endforelse
  </div>

  <!-- Phân trang -->
  <div class="mt-5">
    <nav aria-label="Pagination" class="d-flex justify-content-center">
      {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
    </nav>
  </div>
</div>

<style>
  /* CSS cho phân trang đẹp theo Bootstrap 5 */
  nav[aria-label="Pagination"] .pagination { gap: .5rem; }
  nav[aria-label="Pagination"] .page-link {
    border: 2px solid #e2e8f0;
    color: #475569;
    padding: .6rem 1rem;
    border-radius: .75rem;
    font-weight: 600;
    transition: all .25s ease;
  }
  nav[aria-label="Pagination"] .page-link:hover { background:#0d6efd; color:#fff; border-color:#0d6efd; transform: translateY(-2px); }
  nav[aria-label="Pagination"] .page-item.active .page-link { background:#0d6efd; border-color:#0d6efd; }
  nav[aria-label="Pagination"] .page-item.disabled .page-link { background:#f8fafc; color:#94a3b8; border-color:#e2e8f0; }

  /* Thông tin phân trang */
  .pagination-info {
    text-align: center;
    margin-bottom: 1rem;
    color: #64748b;
    font-weight: 500;
  }

  /* Cải thiện giao diện sản phẩm */
  .product-card {
    transition: all 0.3s ease;
    border: none;
  }

  .product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }

  .product-image-container img {
    transition: transform 0.3s ease;
  }

  .product-card:hover .product-image-container img {
    transform: scale(1.05);
  }

  /* Badge màu sắc */
  .badge.bg-primary-subtle { 
    background: #eaf2ff !important; 
    color: #1d4ed8 !important; 
  }

  /* Form tìm kiếm */
  .form-control, .form-select {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    transition: all 0.3s ease;
  }

  .form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .pagination {
      flex-wrap: wrap;
      gap: 0.25rem;
    }
    
    .pagination .page-link {
      padding: 0.5rem 0.75rem;
      min-width: 40px;
      font-size: 0.9rem;
    }
  }
</style>
@endsection


