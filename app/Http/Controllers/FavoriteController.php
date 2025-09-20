<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Danh sách sản phẩm yêu thích của người dùng
     */
    public function index()
    {
        $user = Auth::user();
        $favorites = Favorite::with('product.category')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);
        return view('shop.favorites', compact('favorites'));
    }

    /**
     * Thêm sản phẩm vào yêu thích
     */
    public function store(Product $product)
    {
        $user = Auth::user();
        $favorite = Favorite::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Đã thêm vào yêu thích!',
            'action' => 'added'
        ]);
    }

    /**
     * Gỡ sản phẩm khỏi yêu thích
     */
    public function destroy(Product $product)
    {
        $user = Auth::user();
        $deleted = Favorite::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->delete();
            
        return response()->json([
            'success' => true,
            'message' => 'Đã gỡ khỏi yêu thích!',
            'action' => 'removed'
        ]);
    }
}


