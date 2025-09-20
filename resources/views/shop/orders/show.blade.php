@extends('layouts.app')

@section('title', 'Đơn hàng #' . $order->id)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Đơn hàng #{{ $order->id }}</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Thông tin đơn</h5>
                    <div class="mb-2"><strong>Người nhận:</strong> {{ $order->receiver_name }}</div>
                    <div class="mb-2"><strong>Điện thoại:</strong> {{ $order->phone }}</div>
                    <div class="mb-2"><strong>Địa chỉ:</strong> {{ $order->address }}</div>
                    <div class="mb-2"><strong>Tổng tiền:</strong> {{ number_format($order->total, 0, ',', '.') }} VNĐ</div>
                    <div class="mb-3">
                        <strong>Trạng thái:</strong>
                        <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'processing' ? 'info' : ($order->status === 'shipping' ? 'secondary' : ($order->status === 'delivered' ? 'success' : 'danger'))) }}">
                            {{ $order->status_label }}
                        </span>
                    </div>

                    @php
                        // Chuẩn hoá trạng thái để nhận diện "chờ xác nhận" dù được lưu khác nhau
                        $statusRaw = strtolower(trim($order->status));
                        $statusNormalized = str_replace(['_', '-'], ' ', $statusRaw);
                        // Cho phép các biến thể thường gặp
                        $isPending = in_array($statusNormalized, ['pending', 'cho xac nhan', 'chờ xác nhận']);
                        $isDelivered = $order->status === 'delivered';
                        
                        // Kiểm tra xem đã đánh giá hết sản phẩm chưa
                        $reviewedProducts = $order->reviews()->pluck('product_id')->toArray();
                        $allProducts = $order->items->pluck('product_id')->toArray();
                        $canReview = $isDelivered && count($reviewedProducts) < count($allProducts);
                    @endphp

                    {{-- Chỉ cho phép hủy khi đơn đang chờ xác nhận --}}
                    @if($isPending)
                        <form method="post" action="{{ route('orders.cancel', $order->id) }}" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn?');">
                            @csrf
                            <button class="btn btn-outline-danger" type="submit">Hủy đơn hàng</button>
                        </form>
                    @elseif($isDelivered && $canReview)
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                            <i class="fas fa-star"></i> Đánh giá sản phẩm
                        </button>
                    @elseif($isDelivered)
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle"></i> Cảm ơn bạn đã đánh giá sản phẩm!
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-outline-danger" type="button" disabled title="Chỉ có thể hủy khi đơn đang chờ xác nhận">
                                Hủy đơn hàng
                            </button>
                            <small class="text-muted">
                                Không thể hủy đơn khi trạng thái hiện tại không phải là CHỜ XÁC NHẬN.
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Sản phẩm</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">SL</th>
                                    <th class="text-end">Tạm tính</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($order->items as $i)
                                <tr>
                                    <td>{{ $i->id }}</td>
                                    <td>{{ $i->product?->name ?? 'N/A' }}</td>
                                    <td class="text-end">{{ number_format($i->price, 0, ',', '.') }} VNĐ</td>
                                    <td class="text-end">{{ $i->qty }}</td>
                                    <td class="text-end">{{ number_format($i->subtotal, 0, ',', '.') }} VNĐ</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal đánh giá sản phẩm -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewModalLabel">
                    <i class="fas fa-star text-warning"></i> Đánh giá sản phẩm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="reviewForm" method="POST" action="{{ route('reviews.store') }}">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="modal-body">
                    <div id="reviewProducts">
                        @foreach($order->items as $item)
                            @if(!in_array($item->product_id, $reviewedProducts))
                                <div class="review-item mb-4 p-3 border rounded" data-product-id="{{ $item->product_id }}">
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="{{ $item->product->image ?? '/images/no-image.png' }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="me-3" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <small class="text-muted">Số lượng: {{ $item->qty }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Đánh giá của bạn:</label>
                                        <div class="rating-stars">
                                            <input type="radio" name="rating[{{ $item->product_id }}]" value="5" id="star5_{{ $item->product_id }}" class="rating-input">
                                            <label for="star5_{{ $item->product_id }}" class="star">★</label>
                                            <input type="radio" name="rating[{{ $item->product_id }}]" value="4" id="star4_{{ $item->product_id }}" class="rating-input">
                                            <label for="star4_{{ $item->product_id }}" class="star">★</label>
                                            <input type="radio" name="rating[{{ $item->product_id }}]" value="3" id="star3_{{ $item->product_id }}" class="rating-input">
                                            <label for="star3_{{ $item->product_id }}" class="star">★</label>
                                            <input type="radio" name="rating[{{ $item->product_id }}]" value="2" id="star2_{{ $item->product_id }}" class="rating-input">
                                            <label for="star2_{{ $item->product_id }}" class="star">★</label>
                                            <input type="radio" name="rating[{{ $item->product_id }}]" value="1" id="star1_{{ $item->product_id }}" class="rating-input">
                                            <label for="star1_{{ $item->product_id }}" class="star">★</label>
                                        </div>
                                        <div class="rating-text mt-2">
                                            <small class="text-muted">Chọn số sao để đánh giá</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="comment_{{ $item->product_id }}" class="form-label">Nhận xét của bạn:</label>
                                        <textarea name="comment[{{ $item->product_id }}]" 
                                                  id="comment_{{ $item->product_id }}" 
                                                  class="form-control" 
                                                  rows="3" 
                                                  placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Gửi đánh giá
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.rating-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.rating-input {
    display: none;
}

.star {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.rating-input:checked ~ .star,
.star:hover,
.star:hover ~ .star {
    color: #ffc107;
}

.rating-input:checked ~ .star {
    color: #ffc107;
}

.review-item {
    transition: all 0.3s ease;
}

.review-item:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý khi chọn sao
    document.querySelectorAll('.rating-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.name.match(/\[(\d+)\]/)[1];
            const rating = this.value;
            const ratingText = this.closest('.review-item').querySelector('.rating-text small');
            
            const texts = {
                1: 'Rất không hài lòng',
                2: 'Không hài lòng',
                3: 'Bình thường', 
                4: 'Hài lòng',
                5: 'Rất hài lòng'
            };
            
            ratingText.textContent = texts[rating];
            ratingText.className = 'text-' + (rating <= 2 ? 'danger' : (rating <= 3 ? 'warning' : 'success'));
        });
    });
    
    // Xử lý submit form
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const ratings = {};
        const comments = {};
        
        // Thu thập dữ liệu đánh giá
        for (let [key, value] of formData.entries()) {
            if (key.startsWith('rating[')) {
                const productId = key.match(/\[(\d+)\]/)[1];
                ratings[productId] = value;
            } else if (key.startsWith('comment[')) {
                const productId = key.match(/\[(\d+)\]/)[1];
                comments[productId] = value;
            }
        }
        
        // Kiểm tra đã chọn đánh giá cho tất cả sản phẩm chưa
        const reviewItems = document.querySelectorAll('.review-item');
        let allRated = true;
        
        reviewItems.forEach(item => {
            const productId = item.dataset.productId;
            if (!ratings[productId]) {
                allRated = false;
                item.style.borderColor = '#dc3545';
            } else {
                item.style.borderColor = '#28a745';
            }
        });
        
        if (!allRated) {
            alert('Vui lòng đánh giá tất cả sản phẩm trước khi gửi!');
            return;
        }
        
        // Gửi dữ liệu
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cảm ơn bạn đã đánh giá sản phẩm!');
                location.reload();
            } else {
                alert('Có lỗi xảy ra: ' + (data.message || 'Vui lòng thử lại'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra, vui lòng thử lại!');
        });
    });
});
</script>
@endsection