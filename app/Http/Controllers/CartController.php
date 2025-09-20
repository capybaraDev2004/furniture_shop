<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Hiển thị trang giỏ hàng
     */
    public function index()
    {
        $user = Auth::user();
        
        // Lấy giỏ hàng của user
        $cart = Cart::where('user_id', $user->id)->first();
        
        if (!$cart) {
            return view('shop.cart', ['items' => [], 'total' => 0, 'cart' => null]);
        }
        
        // Lấy các sản phẩm trong giỏ hàng
        $cartItems = CartItem::with('product')
            ->where('cart_id', $cart->id)
            ->get();
        
        $total = 0;
        $items = [];
        
        foreach ($cartItems as $item) {
            $subtotal = $item->quantity * $item->price;
            $total += $subtotal;
            $items[] = [
                'id' => $item->id,
                'product' => $item->product,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $subtotal
            ];
        }
        
        return view('shop.cart', compact('items', 'total', 'cart'));
    }

    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function add(Request $request, $productId)
    {
        try {
            $user = Auth::user();
            
            // Tìm sản phẩm theo ID
            $product = Product::findOrFail($productId);
            
            if (!$product) {
                return back()->with('error', 'Không tìm thấy sản phẩm!');
            }
            
            // Tìm hoặc tạo giỏ hàng cho user
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
            
            // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();
            
            if ($existingItem) {
                // Nếu đã có, tăng số lượng
                $existingItem->update([
                    'quantity' => $existingItem->quantity + ($request->quantity ?? 1)
                ]);
            } else {
                // Nếu chưa có, tạo mới
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $request->quantity ?? 1,
                    'price' => $product->current_price
                ]);
            }
            
            return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
            
        } catch (\Exception $e) {
            \Log::error('Lỗi thêm vào giỏ hàng: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi thêm vào giỏ hàng: ' . $e->getMessage());
        }
    }

    /**
     * Cập nhật số lượng sản phẩm
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99'
        ]);
        
        $cartItem->update(['quantity' => $request->quantity]);
        
        // Tính subtotal mới
        $subtotal = $cartItem->quantity * $cartItem->price;
        
        // Lấy thông tin tổng quan của giỏ hàng
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();
        
        $cartItems = CartItem::with('product')
            ->where('cart_id', $cart->id)
            ->get();
        
        $totalItems = count($cartItems);
        $totalQuantity = $cartItems->sum('quantity');
        $totalAmount = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật số lượng thành công!',
            'quantity' => $cartItem->quantity,
            'subtotal' => $subtotal,
            'price' => $cartItem->price,
            'cartSummary' => [
                'totalItems' => $totalItems,
                'totalQuantity' => $totalQuantity,
                'totalAmount' => $totalAmount
            ]
        ]);
    }

    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        
        // Lấy thông tin tổng quan của giỏ hàng sau khi xóa
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();
        
        if ($cart) {
            $cartItems = CartItem::with('product')
                ->where('cart_id', $cart->id)
                ->get();
            
            $totalItems = count($cartItems);
            $totalQuantity = $cartItems->sum('quantity');
            $totalAmount = $cartItems->sum(function($item) {
                return $item->quantity * $item->price;
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng!',
                'cartSummary' => [
                    'totalItems' => $totalItems,
                    'totalQuantity' => $totalQuantity,
                    'totalAmount' => $totalAmount
                ]
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng!',
            'cartSummary' => [
                'totalItems' => 0,
                'totalQuantity' => 0,
                'totalAmount' => 0
            ]
        ]);
    }

    /**
     * Làm trống giỏ hàng
     */
    public function clear()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();
        
        if ($cart) {
            CartItem::where('cart_id', $cart->id)->delete();
            $cart->delete();
        }
        
        return back()->with('success', 'Đã làm trống giỏ hàng!');
    }

    /**
     * Lấy số lượng sản phẩm trong giỏ hàng (cho AJAX)
     */
    public function getCartCount()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();
        
        if (!$cart) {
            return response()->json(['count' => 0]);
        }
        
        $count = CartItem::where('cart_id', $cart->id)->sum('quantity');
        
        return response()->json(['count' => $count]);
    }
}
