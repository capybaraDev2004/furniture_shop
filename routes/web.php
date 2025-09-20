<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Broadcast;

// Trang chủ + trang chi tiết sản phẩm (public)
Route::get('/', [ShopController::class, 'home'])->name('shop.home');
Route::get('/home', [ShopController::class, 'home'])->name('home');
// Trang danh sách sản phẩm (search + lọc + phân trang)
Route::get('/products', [ShopController::class, 'index'])->name('shop.products.index');
Route::get('/shop', [ShopController::class, 'index']); // alias
Route::get('/product/{idOrSlug}', [ShopController::class, 'show'])->name('shop.product.show');

// Tin tức (public)
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// FAQ (public)
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
Route::post('/faqs/increment-view', [FaqController::class, 'incrementView'])->name('faqs.increment-view');

// Khu vực yêu cầu đăng nhập + xác thực OTP
// Routes xác thực broadcasting cho kênh private
Broadcast::routes(['middleware' => ['web', 'auth']]);

Route::middleware(['auth', 'require_verification'])->group(function () {

    // Giỏ hàng
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::match(['POST', 'DELETE'], '/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');

    // Checkout (giữ để tương thích, nếu còn dùng)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Đặt hàng theo sản phẩm đã chọn
    Route::post('/orders/place', [OrderController::class, 'place'])->name('orders.place');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/success/{order}', [OrderController::class, 'success'])->name('orders.success');

    // Khu vực khách hàng quản lý đơn của mình
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/my-orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Yêu thích
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/add/{product}', [FavoriteController::class, 'store'])->name('favorites.add');
    Route::delete('/favorites/remove/{product}', [FavoriteController::class, 'destroy'])->name('favorites.remove');

    // Đổi mật khẩu
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

    // Chat khách hàng
    Route::get('/chat', [ChatController::class, 'customer'])->name('chat.customer');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

    // Địa chỉ của tôi
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.set-default');

    // Thanh toán MOMO - Routes mới với PaymentController cập nhật
    Route::get('/payment/momo/{orderId}', [PaymentController::class, 'momo'])->name('payment.momo');
    Route::post('/payment/momo/payment', [PaymentController::class, 'momo_payment'])->name('payment.momo.payment');
    Route::get('/payment/momo/success', [PaymentController::class, 'success'])->name('payment.momo.success');

    // MoMo Callback và IPN - không cần middleware auth (cũ - PaymentController)
    Route::get('/payment/momo/callback-old', [PaymentController::class, 'callback'])->name('payment.momo.callback-old');
    Route::post('/payment/momo/ipn-old', [PaymentController::class, 'ipn'])->name('payment.momo.ipn-old');

    
    // Routes đánh giá sản phẩm
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/products/{product}/reviews', [App\Http\Controllers\ReviewController::class, 'getProductReviews'])->name('reviews.product');
});

// Broadcast channel rules (private-user.{id})
Broadcast::channel('user.{id}', function ($user, $id) {
    // Cho phép user chỉ nghe kênh của chính mình
    return (int) $user->id === (int) $id;
});

// Admin routes - yêu cầu đăng nhập + OTP
Route::middleware(['auth', 'require_verification'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products', AdminProductController::class);

    // Quản lý đơn hàng
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.updatePayment');

    // Quản lý khách hàng
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);

    // Báo cáo & Thống kê
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/chart-data', [ReportController::class, 'getChartData'])->name('reports.chart-data');

    // Quản lý tin tức
    Route::resource('news', AdminNewsController::class);
    
    // Quản lý FAQ
    Route::resource('faqs', AdminFaqController::class);

    // Admin chat
    Route::get('chat', [ChatController::class, 'admin'])->name('chat');
    
    // Quản lý đánh giá
    Route::resource('reviews', App\Http\Controllers\Admin\ReviewController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('reviews/{review}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('reviews/{review}/reject', [App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('reviews.reject');
    Route::get('reviews/stats/products', [App\Http\Controllers\Admin\ReviewController::class, 'productStats'])->name('reviews.product-stats');
    Route::get('reviews/products/{product}', [App\Http\Controllers\Admin\ReviewController::class, 'productReviews'])->name('reviews.product-reviews');
});

// MoMo Callback và IPN - không cần middleware auth
Route::get('/payment/momo/callback-old', [PaymentController::class, 'callback'])->name('payment.momo.callback-old');
Route::post('/payment/momo/ipn', [PaymentController::class, 'ipn'])->name('payment.momo.ipn');

// Routes MOMO Direct Payment (KHÔNG cần auth middleware) - Credit Card
Route::post('/payment/momo/init-direct', [App\Http\Controllers\MOMOPaymentController::class, 'initDirect'])->name('payment.momo.init-direct');
Route::get('/payment/momo/callback-success', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession'])->name('payment.momo.callback-success')->middleware('momo.callback');
Route::get('/payment/momo/callback-direct', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession'])->name('payment.momo.callback-direct')->middleware('momo.callback');
Route::get('/payment/momo/callback-final', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession'])->name('payment.momo.callback-final')->middleware('momo.callback');
Route::post('/payment/momo/ipn-new', [App\Http\Controllers\MOMOPaymentController::class, 'handleIPN'])->name('payment.momo.ipn-new');

// Test route hoàn toàn ngoài middleware
Route::get('/test-no-auth', function() {
    return response()->json(['message' => 'No auth test!', 'time' => now()]);
});

// Test callback hoàn toàn ngoài middleware
Route::get('/test-callback-no-auth', function(\Illuminate\Http\Request $request) {
    \Log::info('Test callback no auth', $request->all());
    return response()->json(['message' => 'Callback no auth works!', 'params' => $request->all()]);
});

// Test callback với controller ngoài middleware
Route::get('/test-callback-controller', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);

// Test callback với controller ngoài middleware - tên khác
Route::get('/test-callback-controller-2', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);

// Test callback với controller ngoài middleware - tên khác 3
Route::get('/test-callback-controller-3', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);

// Test callback với controller ngoài middleware - tên khác 4
Route::get('/test-callback-controller-4', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);

// Test callback với controller ngoài middleware - tên khác 5
Route::get('/test-callback-controller-5', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);

// Test callback với session
Route::get('/test-callback-session', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác
Route::get('/test-callback-session-2', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 3
Route::get('/test-callback-session-3', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 4
Route::get('/test-callback-session-4', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 5
Route::get('/test-callback-session-5', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 6
Route::get('/test-callback-session-6', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 7
Route::get('/test-callback-session-7', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Test callback với session - tên khác 8
Route::get('/test-callback-session-8', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessWithSession']);

// Route xử lý callback và redirect ngay lập tức
Route::get('/payment/momo/process', [PaymentController::class, 'processCallback'])->name('payment.momo.process');

// Test route để debug callback
Route::get('/test-callback', function() {
    return response()->json(['message' => 'Test callback works!', 'time' => now()]);
});

// Routes mới cho MOMO Direct Payment (KHÔNG cần auth middleware) - Credit Card - ĐÃ DI CHUYỂN LÊN TRÊN

// Test callback đơn giản
Route::get('/test-simple-callback', function(\Illuminate\Http\Request $request) {
    \Log::info('Simple callback test', $request->all());
    return response()->json(['message' => 'Simple callback works!', 'params' => $request->all()]);
});

// Test MOMOPaymentController
Route::get('/test-momo-controller', [App\Http\Controllers\MOMOPaymentController::class, 'testCallback']);

// Test handleSuccessSimple
Route::get('/test-handle-success-simple', [App\Http\Controllers\MOMOPaymentController::class, 'handleSuccessSimple']);


// Auth (đăng nhập/đăng ký/đăng xuất)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']); // Thêm dòng này
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Social login - Google
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

// Login verification (OTP)
Route::get('/login/verification', [App\Http\Controllers\Auth\LoginController::class, 'showVerificationForm'])->name('login.verification');
Route::post('/login/verification', [App\Http\Controllers\Auth\LoginController::class, 'verifyCode'])->name('login.verify');
Route::post('/login/verification/resend', [App\Http\Controllers\Auth\LoginController::class, 'resendCode'])->name('login.verification.resend');
Route::get('/login/verification/cancel', [App\Http\Controllers\Auth\LoginController::class, 'cancelVerification'])->name('login.verification.cancel');

// Test route để debug
Route::get('/test-order', function() {
    return response()->json([
        'auth_check' => auth()->check(),
        'user_id' => auth()->id(),
        'user' => auth()->user(),
        'session' => session()->all()
    ]);
});

// Test route để debug OrderController
Route::post('/test-order-create', function(Request $request) {
    try {
        $userId = auth()->id();
        if (!$userId) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }
        
        $cart = App\Models\Cart::where('user_id', $userId)->first();
        if (!$cart) {
            return response()->json(['error' => 'No cart found'], 400);
        }
        
        $cartItems = App\Models\CartItem::where('cart_id', $cart->id)->get();
        
        return response()->json([
            'user_id' => $userId,
            'cart_id' => $cart->id,
            'cart_items_count' => $cartItems->count(),
            'cart_items' => $cartItems->pluck('id')->toArray()
        ]);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Test route để debug OrderController store method (bypass middleware)
Route::middleware(['auth'])->post('/test-orders-store', [OrderController::class, 'store'])->name('test.orders.store');

// Route test tạo đơn hàng không có middleware require_verification
Route::post('/test-create-order', function(\Illuminate\Http\Request $request) {
    try {
        // Kiểm tra authentication
        $userId = auth()->id();
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
                'debug' => [
                    'auth_check' => auth()->check(),
                    'user_id' => $userId,
                    'session_data' => session()->all()
                ]
            ], 401);
        }

        // Kiểm tra cart
        $cart = \App\Models\Cart::where('user_id', $userId)->first();
        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giỏ hàng',
                'debug' => ['user_id' => $userId]
            ], 400);
        }

        // Kiểm tra cart items được chọn
        $selectedItems = $request->input('items', []);
        if (empty($selectedItems)) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng chọn ít nhất một sản phẩm',
                'debug' => ['cart_id' => $cart->id]
            ], 400);
        }

        $cartItems = $cart->items()->with('product')->whereIn('id', $selectedItems)->get();
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm được chọn',
                'debug' => ['cart_id' => $cart->id, 'selected_items' => $selectedItems]
            ], 400);
        }

        // Tạo đơn hàng
        $orderData = [
            'user_id' => $userId,
            'receiver_name' => $request->receiver_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'pending',
            'total' => 0,
            'payment_method' => $request->payment_method ?? 'COD',
            'is_paid' => false
        ];

        $order = \App\Models\Order::create($orderData);

        // Tạo order items và tính tổng
        $total = 0;
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->product) {
                throw new \Exception('Sản phẩm không tồn tại');
            }

            $currentPrice = $cartItem->product->current_price;
            if (!$currentPrice || $currentPrice <= 0) {
                throw new \Exception('Giá sản phẩm không hợp lệ');
            }

            $subtotal = $cartItem->quantity * $currentPrice;
            $total += $subtotal;

            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'qty' => $cartItem->quantity,
                'price' => $currentPrice,
                'subtotal' => $subtotal,
            ]);
        }

        // Cập nhật tổng tiền
        $order->update(['total' => $total]);

        // Trừ kho sản phẩm
        foreach ($cartItems as $cartItem) {
            if ($cartItem->product) {
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }
        }

        // Xóa các mục đã chọn trong giỏ hàng sau khi tạo đơn
        $cart->items()->whereIn('id', $selectedItems)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tạo đơn hàng thành công',
            'order_id' => $order->id,
            'debug' => [
                'order_id' => $order->id,
                'total' => $total,
                'items_count' => $cartItems->count()
            ]
        ]);

    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
            'debug' => [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ], 500);
    }
});

// Test route hoàn toàn không có middleware để debug
Route::post('/debug-orders-store', function(\Illuminate\Http\Request $request) {
    try {
        // Kiểm tra authentication
        $userId = auth()->id();
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
                'debug' => [
                    'auth_check' => auth()->check(),
                    'user_id' => $userId,
                    'session_data' => session()->all()
                ]
            ], 401);
        }

        // Kiểm tra cart
        $cart = App\Models\Cart::where('user_id', $userId)->first();
        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giỏ hàng',
                'debug' => [
                    'user_id' => $userId,
                    'cart_exists' => false
                ]
            ], 400);
        }

        // Kiểm tra cart items
        $cartItems = App\Models\CartItem::with('product')
            ->where('cart_id', $cart->id)
            ->whereIn('id', $request->items ?? [])
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Không có sản phẩm hợp lệ trong giỏ hàng',
                'debug' => [
                    'requested_items' => $request->items,
                    'cart_items_count' => $cartItems->count(),
                    'cart_items' => $cartItems->pluck('id')->toArray()
                ]
            ], 400);
        }

        // Kiểm tra products
        $invalidProducts = [];
        foreach ($cartItems as $item) {
            if (!$item->product) {
                $invalidProducts[] = [
                    'cart_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'error' => 'Product not found'
                ];
            } elseif (!$item->product->current_price || $item->product->current_price <= 0) {
                $invalidProducts[] = [
                    'cart_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'original_price' => $item->product->original_price,
                    'discounted_price' => $item->product->discounted_price,
                    'current_price' => $item->product->current_price,
                    'error' => 'Invalid price'
                ];
            }
        }

        if (!empty($invalidProducts)) {
            return response()->json([
                'success' => false,
                'message' => 'Có sản phẩm không hợp lệ',
                'debug' => [
                    'invalid_products' => $invalidProducts
                ]
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tất cả kiểm tra đều OK',
            'debug' => [
                'user_id' => $userId,
                'cart_id' => $cart->id,
                'cart_items_count' => $cartItems->count(),
                'cart_items' => $cartItems->map(function($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'quantity' => $item->quantity,
                        'price' => $item->product->current_price,
                        'subtotal' => $item->quantity * $item->product->current_price
                    ];
                })->toArray()
            ]
        ]);

    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Lỗi hệ thống: ' . $e->getMessage(),
            'debug' => [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]
        ], 500);
    }
});

// Test route để debug orders success
Route::get('/test-orders-success/{orderId}', function($orderId) {
    $order = App\Models\Order::find($orderId);
    if (!$order) {
        return response()->json(['error' => 'Order not found']);
    }
    
    return response()->json([
        'order_id' => $order->id,
        'status' => $order->status,
        'is_paid' => $order->is_paid,
        'payment_method' => $order->payment_method,
        'user_id' => $order->user_id,
        'redirect_url' => route('orders.success', $order->id) . '?payment=success&order_id=' . $order->id
    ]);
});

Route::get('/test-email', function() {
    try {
        Mail::raw('Test email từ Furniture Shop', function ($message) {
            $message->to('your-test-email@gmail.com')
                   ->subject('Test Email');
        });
        return 'Email đã được gửi thành công!';
    } catch (\Exception $e) {
        return 'Lỗi gửi email: ' . $e->getMessage();
    }
});

// Fallback
Route::fallback(function () {
    return view('error');
});

