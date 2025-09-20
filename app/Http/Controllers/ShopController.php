<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Trang danh sách sản phẩm: tìm kiếm, lọc theo giá, danh mục, phân trang
     */
    public function index(Request $request)
    {
        // Lấy input và chuẩn hoá
        $searchKeyword = trim((string)$request->get('q', ''));
        $categoryId = $request->get('cat');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');

        // Query sản phẩm kèm category
        $productsQuery = Product::with('category')
            ->when($searchKeyword !== '', function ($query) use ($searchKeyword) {
                // Tìm theo tên và mô tả
                $kw = "%{$searchKeyword}%";
                $query->where(function ($q) use ($kw) {
                    $q->where('name', 'like', $kw)
                      ->orWhere('description', 'like', $kw);
                });
            })
            ->when(!empty($categoryId), function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($minPrice !== null && $minPrice !== '', function ($query) use ($minPrice) {
                // Lọc theo giá hiện tại (ưu tiên discounted_price nếu có)
                $query->whereRaw('(COALESCE(discounted_price, original_price)) >= ?', [$minPrice]);
            })
            ->when($maxPrice !== null && $maxPrice !== '', function ($query) use ($maxPrice) {
                $query->whereRaw('(COALESCE(discounted_price, original_price)) <= ?', [$maxPrice]);
            })
            ->orderByDesc('id');

        // Phân trang
        $products = $productsQuery->paginate(12)->withQueryString();

        // Danh mục để hiển thị filter
        $categories = Category::orderBy('name')->get();

        $favoriteIds = auth()->check()
            ? Favorite::where('user_id', auth()->id())->pluck('product_id')->toArray()
            : [];

        return view('shop.products', [
            'products' => $products,
            'categories' => $categories,
            'q' => $searchKeyword,
            'selectedCategoryId' => $categoryId,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'favoriteIds' => $favoriteIds,
        ]);
    }
    public function home(Request $request)
    {
        // Lấy sản phẩm để hiển thị trên trang chủ
        $products = Product::with('category')
            ->when($request->q, function($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->cat, function($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->take(6)
            ->get();
            
        $categories = Category::orderBy('name')->get();

        // Danh sách sản phẩm đã yêu thích để hiển thị trạng thái tim
        $favoriteIds = auth()->check()
            ? Favorite::where('user_id', auth()->id())->pluck('product_id')->toArray()
            : [];
        
        // Đảm bảo trả về view chính với layout app
        return view('home', [
            'products' => $products,
            'categories' => $categories,
            'favoriteIds' => $favoriteIds,
        ]);
    }

    public function show($idOrSlug)
    {
        // Tìm sản phẩm theo slug nếu có cột slug, nếu không tìm theo id
        $productQuery = Product::query();

        // Kiểm tra có cột slug trong bảng không (để dùng chung cho cả 2 trường hợp)
        $hasSlugColumn = \Illuminate\Support\Facades\Schema::hasColumn('products', 'slug');

        if ($hasSlugColumn) {
            $product = $productQuery->where('slug', $idOrSlug)->orWhere('id', $idOrSlug)->firstOrFail();
        } else {
            $product = $productQuery->where('id', $idOrSlug)->firstOrFail();
        }

        // Tải thêm quan hệ cần thiết để hiển thị chi tiết
        $product->load(['category']);

        // Load đánh giá đã được duyệt với thông tin user
        $reviews = \App\Models\Review::with('user')
            ->where('product_id', $product->id)
            ->where('is_approved', true)
            ->latest()
            ->get();

        // Tính điểm đánh giá trung bình
        $averageRating = $reviews->avg('rating');
        $totalReviews = $reviews->count();

        // Gợi ý sản phẩm liên quan cùng danh mục (loại trừ chính nó)
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(8)
            ->get();

        $isFavorited = auth()->check()
            ? Favorite::where('user_id', auth()->id())->where('product_id', $product->id)->exists()
            : false;

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'isFavorited' => $isFavorited,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
        ]);
    }
}

