@extends('layouts.app')

@section('title', 'Yêu thích của tôi')

@section('content')
<div class="container-fluid px-0">
  <div class="bg-white border rounded-3 p-3 p-md-4 shadow-sm mb-4 d-flex justify-content-between align-items-center">
    <h4 class="mb-0"><i class="fas fa-heart text-danger me-2"></i>Sản phẩm yêu thích</h4>
  </div>

  <div class="row g-4">
    @forelse($favorites as $fav)
      @php $product = $fav->product; @endphp
      <div class="col-6 col-md-4 col-lg-3">
        <div class="product-card bg-white rounded-4 shadow-lg h-100 overflow-hidden border-0">
          <div class="position-relative">
            <a href="{{ route('shop.product.show', $product->slug ?? $product->id) }}" class="d-block">
              <img src="{{ $product->image ?: 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=600&q=80' }}" class="w-100" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
            </a>
            <form action="{{ route('favorites.remove', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger rounded-circle" title="Gỡ khỏi yêu thích" style="width:42px;height:42px"><i class="fas fa-times"></i></button>
            </form>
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
              <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-success w-100 rounded-pill flex-grow-1"><i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ</button>
                <a href="{{ route('shop.product.show', $product->slug ?? $product->id) }}" class="btn btn-outline-secondary rounded-pill" title="Xem chi tiết" style="width:52px"><i class="fas fa-eye"></i></a>
              </form>
            @else
              <div class="text-center"><span class="badge bg-danger">Hết hàng</span></div>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12"><div class="text-center text-muted py-5">Bạn chưa thêm sản phẩm nào vào yêu thích.</div></div>
    @endforelse
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $favorites->links('pagination::bootstrap-5') }}
  </div>
</div>

<style>
  .product-card { transition: all .3s ease; }
  .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,.15); }
</style>
@endsection


