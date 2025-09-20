<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    /**
     * Lưu đánh giá sản phẩm
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:orders,id',
                'rating' => 'required|array',
                'rating.*' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|array',
                'comment.*' => 'nullable|string|max:1000'
            ]);

            $order = Order::findOrFail($request->order_id);
            
            // Kiểm tra đơn hàng có thuộc về user hiện tại không
            if ($order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền đánh giá đơn hàng này'
                ], 403);
            }

            // Kiểm tra đơn hàng đã giao chưa
            if ($order->status !== 'delivered') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể đánh giá sản phẩm khi đơn hàng đã giao'
                ], 400);
            }

            $reviews = [];
            $ratings = $request->input('rating', []);
            $comments = $request->input('comment', []);

            foreach ($ratings as $productId => $rating) {
                // Kiểm tra sản phẩm có trong đơn hàng không
                $orderItem = $order->items()->where('product_id', $productId)->first();
                if (!$orderItem) {
                    continue;
                }

                // Kiểm tra đã đánh giá chưa
                $existingReview = Review::where('user_id', Auth::id())
                    ->where('product_id', $productId)
                    ->where('order_id', $order->id)
                    ->first();

                if ($existingReview) {
                    continue;
                }

                // Tạo đánh giá mới
                $review = Review::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'order_id' => $order->id,
                    'rating' => $rating,
                    'comment' => $comments[$productId] ?? null,
                    'is_approved' => false // Mặc định chưa duyệt
                ]);

                $reviews[] = $review;
                
                Log::info('Review created', [
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'order_id' => $order->id,
                    'rating' => $rating
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã đánh giá sản phẩm! Đánh giá của bạn sẽ được duyệt trước khi hiển thị.',
                'reviews_count' => count($reviews)
            ]);

        } catch (\Exception $e) {
            Log::error('Review creation failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'order_id' => $request->order_id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lưu đánh giá. Vui lòng thử lại.'
            ], 500);
        }
    }

    /**
     * Lấy danh sách đánh giá của sản phẩm (cho trang sản phẩm)
     */
    public function getProductReviews($productId)
    {
        $reviews = Review::with('user')
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reviews);
    }
}