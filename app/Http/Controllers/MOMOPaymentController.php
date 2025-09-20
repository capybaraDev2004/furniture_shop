<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class MOMOPaymentController extends Controller
{
    // ==========================
    // Đặt cấu hình thông số MoMo test - Credit Card (v2 API)
    // ==========================
    private $endpoint = 'https://test-payment.momo.vn/v2/gateway/api/create';
    private $partnerCode = 'MOMOBKUN20180529';
    private $accessKey = 'klm05TvNBzhg7h7j';
    private $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

    /**
     * Khởi tạo thanh toán MOMO - Tạo đơn hàng tạm thời trước
     */
    public function initDirect(Request $request)
    {
        Log::info('MOMO Direct Init Request', $request->all());
        
        // Kiểm tra authentication
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để tiếp tục.'
            ], 401);
        }
        
        $request->validate([
            'receiver_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*' => 'integer|exists:cart_items,id',
            'payment_method' => 'required|string|in:MOMO',
            // Credit Card không cần bank_code
        ]);

        try {
            $userId = Auth::id();
            
            // Lấy giỏ hàng của user
            $cart = Cart::where('user_id', $userId)->first();
            if (!$cart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Giỏ hàng của bạn đang trống.'
                ], 400);
            }

            $cartItems = CartItem::with('product')
                ->where('cart_id', $cart->id)
                ->whereIn('id', $request->items)
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn ít nhất một sản phẩm để đặt.'
                ], 400);
            }

            // Tính tổng tiền
            $total = 0;
            foreach ($cartItems as $cartItem) {
                if (!$cartItem->product) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sản phẩm không tồn tại hoặc đã bị xóa'
                    ], 400);
                }
                $total += $cartItem->quantity * $cartItem->product->current_price;
            }

            // TẠO ĐƠN HÀNG TẠM THỜI với status = pending
            $order = DB::transaction(function () use ($request, $cartItems, $userId, $total) {
                // Tạo đơn hàng tạm thời
                $order = Order::create([
                    'user_id' => $userId,
                    'receiver_name' => $request->receiver_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'total' => $total,
                    'status' => 'pending', // Tạm thời chờ thanh toán
                    'payment_status' => 'pending',
                    'is_paid' => false,
                    'payment_method' => 'MOMO',
                ]);

                // Tạo order items
                foreach ($cartItems as $cartItem) {
                    $subtotal = $cartItem->quantity * $cartItem->product->current_price;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'qty' => $cartItem->quantity,
                        'price' => $cartItem->product->current_price,
                        'subtotal' => $subtotal,
                    ]);
                }

                return $order;
            });

            // Tạo MOMO payment request với orderId thực - Credit Card
            // Redirect trực tiếp về trang success của bạn - KHÔNG CẦN CALLBACK
            $redirectUrl = route('orders.success', $order->id) . '?payment=success&order_id=' . $order->id;
            $notifyUrl = route('orders.success', $order->id) . '?payment=success&order_id=' . $order->id; // Cùng URL với redirectUrl
            $momoOrderId = time() . '_' . $order->id; // Format giống PaymentController
            $requestId = uniqid();

            $orderInfo = "Thanh toan don hang #{$order->id}";
            $amount = (string) max(1000, (int) $total);
            $extraData = ''; // Credit Card không cần bankCode

            // Sử dụng cấu hình ATM (hoạt động với v2 API)
            $requestType = 'payWithATM';

            // Signature cho v2 API Credit Card
            $rawHash = "accessKey={$this->accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$notifyUrl}"
                . "&orderId={$momoOrderId}&orderInfo={$orderInfo}&partnerCode={$this->partnerCode}"
                . "&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";

            Log::info('MoMo v2 Credit Card rawHash for signature: ' . $rawHash);

            $signature = hash_hmac('sha256', $rawHash, $this->secretKey);

            $payload = [
                'partnerCode' => $this->partnerCode,
                'partnerName' => "Furniture Shop",
                'storeId' => "Store_01",
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $momoOrderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $notifyUrl,
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => $requestType,
                'signature' => $signature,
            ];

            Log::info('MoMo request payload: ', $payload);

            $response = Http::withHeaders(['Content-Type' => 'application/json; charset=UTF-8'])
                ->withoutVerifying()
                ->post($this->endpoint, $payload);

            if (!$response->successful()) {
                Log::error('MoMo create payment failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                
                // Xóa đơn hàng tạm thời nếu không tạo được payment
                $order->delete();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể kết nối MoMo (' . $response->status() . '). Vui lòng thử lại.'
                ], 400);
            }

            $json = $response->json();
            Log::info('MoMo response:', $json);

            if (!empty($json['payUrl'])) {
                // Cập nhật đơn hàng với thông tin MOMO
                $order->update([
                    'momo_request_id' => $requestId,
                    'momo_order_id' => $momoOrderId,
                ]);
                
                return response()->json([
                    'success' => true,
                    'pay_url' => $json['payUrl'],
                    'message' => 'Đang chuyển hướng đến trang thanh toán MOMO...'
                ]);
            }

            // Không có payUrl → xóa đơn hàng tạm thời
            $order->delete();
            
            $msg = $json['message'] ?? 'MoMo không trả về payUrl.';
            Log::error('MoMo payUrl missing', ['response' => $json]);
            return response()->json([
                'success' => false,
                'message' => 'Không tạo được link thanh toán MoMo: ' . $msg
            ], 400);

        } catch (\Exception $e) {
            Log::error('MoMo request exception', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi tạo thanh toán MoMo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test method để debug callback
     */
    public function testCallback(Request $request)
    {
        Log::info('MOMOPaymentController testCallback', $request->all());
        return response()->json(['message' => 'MOMOPaymentController test works!', 'params' => $request->all()]);
    }

    /**
     * Test method để debug callback với session
     */
    public function handleSuccessWithSession(Request $request)
    {
        Log::info('MOMOPaymentController handleSuccessWithSession - START', $request->all());
        
        try {
            Log::info('MOMOPaymentController handleSuccessWithSession - INSIDE TRY', $request->all());
            
            // Kiểm tra session
            $sessionId = session()->getId();
            $currentUserId = auth()->id();
            $savedUserId = session('momo_callback_user_id');
            $savedOrderId = session('momo_callback_order_id');
            
            Log::info('MOMOPaymentController handleSuccessWithSession - SESSION INFO', [
                'session_id' => $sessionId,
                'current_user_id' => $currentUserId,
                'is_authenticated' => auth()->check(),
                'saved_user_id' => $savedUserId,
                'saved_order_id' => $savedOrderId
            ]);
            
            $resultCode = $request->input('resultCode');
            $orderId = $request->input('orderId');
            
            Log::info('MOMOPaymentController handleSuccessWithSession - PARSED', [
                'resultCode' => $resultCode,
                'orderId' => $orderId
            ]);
            
            if ($resultCode === '0' || $resultCode === 0) {
                Log::info('MOMOPaymentController handleSuccessWithSession - SUCCESS');
                
                // Lấy orderId thực từ format "time_orderId"
                $realOrderId = null;
                if ($orderId) {
                    $parts = explode('_', $orderId);
                    $realOrderId = end($parts);
                }
                
                Log::info('MOMOPaymentController handleSuccessWithSession - REAL ORDER ID', ['realOrderId' => $realOrderId]);
                
                // Cập nhật đơn hàng thành công
                if ($realOrderId && $order = Order::find($realOrderId)) {
                    try {
                        // Kiểm tra user của order
                        $orderUserId = $order->user_id;
                        
                        Log::info('MOMOPaymentController handleSuccessWithSession - ORDER USER INFO', [
                            'order_id' => $order->id,
                            'order_user_id' => $orderUserId,
                            'current_user_id' => $currentUserId,
                            'user_match' => ($orderUserId == $currentUserId)
                        ]);
                        
                        DB::transaction(function () use ($order, $orderId, $request) {
                            // Cập nhật trạng thái đơn hàng
                            $order->update([
                                'status' => 'processing',
                                'is_paid' => true,
                                'momo_transaction_id' => $request->input('transId'),
                                'momo_response_time' => $request->input('responseTime'),
                            ]);
                            
                            Log::info('MOMOPaymentController handleSuccessWithSession - ORDER UPDATED', [
                                'order_id' => $order->id,
                                'status' => 'processing',
                                'is_paid' => true
                            ]);
                        });
                        
                        Log::info('MOMOPaymentController handleSuccessWithSession - ORDER UPDATE SUCCESS');
                        
                        // Kiểm tra user và redirect phù hợp
                        if ($savedUserId && $orderUserId == $savedUserId) {
                            // User đã lưu trong session và đúng user của order
                            Log::info('MOMOPaymentController handleSuccessWithSession - SAVED USER MATCH, REDIRECT TO SUCCESS');
                            
                            // Xóa session đã lưu
                            session()->forget(['momo_callback_user_id', 'momo_callback_order_id']);
                            
                            return redirect()->route('orders.success', $realOrderId)
                                ->with('success', 'Thanh toán MOMO thành công! Đơn hàng #' . $realOrderId . ' đã được xác nhận.');
                        } else if ($currentUserId && $orderUserId == $currentUserId) {
                            // User đang đăng nhập và đúng user của order
                            Log::info('MOMOPaymentController handleSuccessWithSession - CURRENT USER MATCH, REDIRECT TO SUCCESS');
                            return redirect()->route('orders.success', $realOrderId)
                                ->with('success', 'Thanh toán MOMO thành công! Đơn hàng #' . $realOrderId . ' đã được xác nhận.');
                        } else if ($currentUserId && $orderUserId != $currentUserId) {
                            // User đang đăng nhập nhưng không phải user của order
                            Log::info('MOMOPaymentController handleSuccessWithSession - USER MISMATCH, REDIRECT TO LOGIN');
                            return redirect()->route('login')
                                ->with('error', 'Đơn hàng này không thuộc về tài khoản của bạn. Vui lòng đăng nhập đúng tài khoản.');
                        } else {
                            // User chưa đăng nhập, redirect về login với thông báo
                            Log::info('MOMOPaymentController handleSuccessWithSession - USER NOT LOGGED IN, REDIRECT TO LOGIN');
                            return redirect()->route('login')
                                ->with('success', 'Thanh toán MOMO thành công! Đơn hàng #' . $realOrderId . ' đã được xác nhận. Vui lòng đăng nhập để xem chi tiết.');
                        }
                            
                    } catch (\Exception $e) {
                        Log::error('MOMOPaymentController handleSuccessWithSession - ORDER UPDATE FAILED', [
                            'error' => $e->getMessage(),
                            'order_id' => $realOrderId
                        ]);
                        
                        return redirect()->route('orders.index')
                            ->with('error', 'Thanh toán thành công nhưng có lỗi khi cập nhật đơn hàng. Vui lòng liên hệ hỗ trợ.');
                    }
                } else {
                    Log::error('MOMOPaymentController handleSuccessWithSession - ORDER NOT FOUND', ['realOrderId' => $realOrderId]);
                    return redirect()->route('orders.index')
                        ->with('error', 'Không tìm thấy đơn hàng. Vui lòng liên hệ hỗ trợ.');
                }
            } else {
                Log::info('MOMOPaymentController handleSuccessWithSession - FAILED');
                return redirect()->route('orders.index')
                    ->with('error', 'Thanh toán MOMO thất bại. Vui lòng thử lại.');
            }
            
        } catch (\Exception $e) {
            Log::error('MOMOPaymentController handleSuccessWithSession - EXCEPTION', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Xử lý callback từ MOMO - Redirect về /my-orders
     */
    public function handleSuccess(Request $request)
    {
        Log::info('MOMO Callback received - START', $request->all());
        
        try {
            Log::info('MOMO Callback received - INSIDE TRY', $request->all());
            
            $resultCode = $request->input('resultCode');
            $orderId = $request->input('orderId');
            $transId = $request->input('transId');
            $amount = $request->input('amount');
            $message = $request->input('message');
            $orderInfo = $request->input('orderInfo');
            
            Log::info('MOMO Callback parsed', [
                'resultCode' => $resultCode,
                'orderId' => $orderId,
                'transId' => $transId,
                'amount' => $amount,
                'message' => $message
            ]);
            
            // Lấy orderId thực từ format "time_orderId"
            $realOrderId = null;
            if ($orderId) {
                $parts = explode('_', $orderId);
                $realOrderId = end($parts);
            }
            
            Log::info('MOMO Real Order ID', ['realOrderId' => $realOrderId]);

            if ($resultCode === '0' || $resultCode === 0) {
                // ✅ Thanh toán thành công - CẬP NHẬT ĐƠN HÀNG
                if ($realOrderId && $order = Order::find($realOrderId)) {
                    try {
                        DB::transaction(function () use ($order, $orderId, $transId, $amount, $message, $orderInfo) {
                            // Cập nhật trạng thái đơn hàng
                            $order->update([
                                'status' => 'processing',
                                'payment_status' => 'paid',
                                'is_paid' => true,
                                'momo_transaction_id' => $transId,
                                'momo_response_time' => now(),
                            ]);

                            // Trừ kho sản phẩm
                            foreach ($order->items as $item) {
                                if ($item->product) {
                                    $item->product->decrement('stock', $item->qty);
                                }
                            }

                            // Xóa cart items đã đặt
                            $cart = Cart::where('user_id', $order->user_id)->first();
                            if ($cart) {
                                $cartItemIds = $order->items->pluck('product_id')->toArray();
                                CartItem::where('cart_id', $cart->id)
                                    ->whereIn('product_id', $cartItemIds)
                                    ->delete();
                            }

                            // Tạo payment record
                            Payment::create([
                                'order_id' => $order->id,
                                'payment_method' => 'MOMO',
                                'momo_order_id' => $orderId,
                                'momo_trans_id' => $transId,
                                'amount' => $amount ?? $order->total,
                                'status' => 'success',
                                'order_info' => $orderInfo,
                                'message' => $message,
                                'response_time' => now(),
                            ]);
                        });

                        Log::info('MOMO Payment Success - Order Updated', [
                            'order_id' => $order->id,
                            'momo_order_id' => $orderId,
                            'trans_id' => $transId,
                            'amount' => $amount
                        ]);

                        // ✅ REDIRECT VỀ TRANG SUCCESS VỚI MESSAGE THÀNH CÔNG
                        return redirect()->route('orders.success', $order->id)
                            ->with('payment_success', true)
                            ->with('payment_message', $message ?? 'Thanh toán thành công!');

                    } catch (\Exception $e) {
                        Log::error('Failed to update order after MOMO success', [
                            'error' => $e->getMessage(),
                            'order_id' => $order->id
                        ]);
                        
                        // Redirect về trang success với message lỗi
                        return redirect()->route('orders.success', $order->id)
                            ->with('payment_success', false)
                            ->with('payment_message', 'Thanh toán thành công nhưng có lỗi khi cập nhật đơn hàng. Vui lòng liên hệ hỗ trợ.');
                    }
                } else {
                    Log::error('MOMO Success but order not found', [
                        'momo_order_id' => $orderId,
                        'real_order_id' => $realOrderId
                    ]);
                    
                    // Redirect về trang success với message lỗi
                    return redirect()->route('orders.success', $realOrderId ?? 0)
                        ->with('payment_success', false)
                        ->with('payment_message', 'Thanh toán thành công nhưng không tìm thấy đơn hàng. Vui lòng liên hệ hỗ trợ.');
                }
            } else {
                // ❌ Thất bại/hủy - Xóa đơn hàng tạm thời và redirect về trang success với message thất bại
                if ($realOrderId && $order = Order::find($realOrderId)) {
                    $order->delete();
                    
                    Log::warning('MOMO Payment Failed - Order Deleted', [
                        'result_code' => $resultCode,
                        'order_id' => $realOrderId,
                        'message' => $message
                    ]);
                }

                // ✅ REDIRECT VỀ TRANG SUCCESS VỚI MESSAGE THẤT BẠI
                return redirect()->route('orders.success', $realOrderId ?? 0)
                    ->with('payment_success', false)
                    ->with('payment_message', $message ?? 'Thanh toán thất bại hoặc bị hủy. Vui lòng thử lại.');
            }

        } catch (\Exception $e) {
            Log::error('MOMO Callback Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            // Redirect về trang success với message lỗi
            return redirect()->route('orders.success', $realOrderId ?? 0)
                ->with('payment_success', false)
                ->with('payment_message', 'Có lỗi xảy ra khi xử lý callback MOMO: ' . $e->getMessage());
        }
    }

    /**
     * Xử lý IPN từ MOMO (server-to-server)
     */
    public function handleIPN(Request $request)
    {
        Log::info('MoMo IPN payload:', $request->all());
        
        if ($request->filled('orderId')) {
            $parts = explode('_', $request->orderId);
            $orderId = end($parts);
            if ($order = Order::find($orderId)) {
                if ((string)($request->resultCode) === '0') {
                    // Thanh toán thành công
                    $order->update([
                        'status' => 'processing',
                        'payment_status' => 'paid',
                        'is_paid' => true
                    ]);
                    
                    // Trừ kho và xóa cart items
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->decrement('stock', $item->qty);
                        }
                    }
                    
                    $cart = Cart::where('user_id', $order->user_id)->first();
                    if ($cart) {
                        $cartItemIds = $order->items->pluck('product_id')->toArray();
                        CartItem::where('cart_id', $cart->id)
                            ->whereIn('product_id', $cartItemIds)
                            ->delete();
                    }
                    
                    Log::info('MOMO IPN Success - Order Updated', [
                        'order_id' => $order->id,
                        'result_code' => $request->resultCode
                    ]);
                } else {
                    // Thanh toán thất bại - Xóa đơn hàng tạm thời
                    $order->delete();
                    
                    Log::warning('MOMO IPN Failed - Order Deleted', [
                        'order_id' => $order->id,
                        'result_code' => $request->resultCode
                    ]);
                }
            }
        }
        
        return response()->json(['resultCode' => 0, 'message' => 'Received']);
    }
}
