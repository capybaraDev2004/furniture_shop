<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;       
use App\Models\OrderItem;   // ✅ Thêm import
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // ✅ Thêm import

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // ✅ Vẫn dùng được nếu Controller extends chuẩn
    }

    public function checkout()
    {
        $cart = session('cart', []);
        abort_if(empty($cart), 404);

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $total = 0;
        $items = [];

        foreach ($cart as $id => $qty) {
            if (isset($products[$id])) {
                $p = $products[$id];
                $subtotal = $qty * $p->price;
                $items[] = [
                    'product'  => $p,
                    'qty'      => $qty,
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        return view('shop.checkout', compact('items', 'total'));
    }

    public function place(Request $r)
    {
        $r->validate(['method' => 'required|in:cod,bank,visa']);

        $cart = session('cart', []);
        abort_if(empty($cart), 404);

        DB::transaction(function () use ($cart, $r, &$order) {
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $total = 0;

            $order = Order::create([
                'user_id' => Auth::id(), // ✅ Dùng Auth facade
                'total'   => 0,
                'status'  => 'pending'
            ]);

            foreach ($cart as $id => $qty) {
                if (isset($products[$id])) {
                    $p = $products[$id];
                    $sub = $qty * $p->price;
                    $total += $sub;

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $p->id,
                        'qty'        => $qty,
                        'price'      => $p->price,
                        'subtotal'   => $sub
                    ]);
                }
            }

            // Giả lập thanh toán thành công
            $order->update([
                'total'  => $total,
                'status' => 'paid'
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method'   => $r->input('method'), // hoặc $r->get('method')
                'amount'   => $total,
                'status'   => 'success'
            ]);
        });

        session()->forget('cart');
        return redirect()
            ->route('shop.success', $order->id)
            ->with('success', 'Đặt hàng thành công!');
    }

    public function success(Order $order)
    {
        abort_if(
            $order->user_id !== Auth::id() && !Auth::user()?->is_admin,
            403
        );

        return view('shop.success', compact('order'));
    }
}
