<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    /**
     * Hiển thị danh sách đánh giá
     */
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product', 'order']);
        
        // Lọc theo sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        
        // Lọc theo trạng thái duyệt
        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_approved', false);
            }
        }
        
        // Lọc theo điểm đánh giá
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }
        
        $reviews = $query->orderBy('created_at', 'desc')->paginate(20);
        $products = Product::orderBy('name')->get();
        
        return view('admin.reviews.index', compact('reviews', 'products'));
    }
    
    /**
     * Hiển thị chi tiết đánh giá
     */
    public function show(Review $review)
    {
        $review->load(['user', 'product', 'order']);
        return view('admin.reviews.show', compact('review'));
    }
    
    /**
     * Duyệt đánh giá
     */
    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        
        Log::info('Review approved', [
            'review_id' => $review->id,
            'product_id' => $review->product_id,
            'user_id' => $review->user_id
        ]);
        
        return redirect()->back()->with('success', 'Đánh giá đã được duyệt thành công!');
    }
    
    /**
     * Từ chối đánh giá
     */
    public function reject(Review $review)
    {
        $review->delete();
        
        Log::info('Review rejected', [
            'review_id' => $review->id,
            'product_id' => $review->product_id,
            'user_id' => $review->user_id
        ]);
        
        return redirect()->back()->with('success', 'Đánh giá đã bị từ chối và xóa!');
    }
    
    /**
     * Thống kê đánh giá theo sản phẩm
     */
    public function productStats()
    {
        $products = Product::withCount(['reviews as total_reviews', 'reviews as approved_reviews' => function($query) {
            $query->where('is_approved', true);
        }])
        ->withAvg('reviews as avg_rating', 'rating')
        ->having('total_reviews', '>', 0)
        ->orderBy('total_reviews', 'desc')
        ->get();
        
        return view('admin.reviews.product-stats', compact('products'));
    }
    
    /**
     * Xem đánh giá của sản phẩm cụ thể
     */
    public function productReviews(Product $product)
    {
        $reviews = $product->reviews()
            ->with(['user', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.reviews.product-reviews', compact('product', 'reviews'));
    }
}