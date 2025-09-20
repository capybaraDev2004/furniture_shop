<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderItem;

class OrderController extends Controller
{
	// Đặt hàng từ các cart item được chọn
	public function place(Request $request)
	{
		// validate input từ form đặt hàng
		$request->validate([
			'receiver_name' => 'required|string|max:255',
			'phone' => 'required|string|max:20',
			'address' => 'required|string|max:255',
			'items' => 'required|array|min:1', // danh sách cart_item_id
			'items.*' => 'integer|exists:cart_items,id',
			'payment_method' => 'required|string|in:COD,MOMO', // Bắt buộc phải có payment_method
		]);

		// Log payment method để debug
		\Log::info('Order Place Request', [
			'payment_method' => $request->payment_method,
			'all_data' => $request->all()
		]);

		try {
			$userId = Auth::id();

			// Lấy giỏ hàng của user để đảm bảo chỉ đặt sản phẩm của chính mình
			$cart = Cart::where('user_id', $userId)->first();
			
			if (!$cart) {
				return back()->with('error', 'Giỏ hàng của bạn đang trống.');
			}

			$cartItems = CartItem::with('product')
				->where('cart_id', $cart->id)
				->whereIn('id', $request->items)
				->get();

			// Nếu không có item hợp lệ
			if ($cartItems->isEmpty()) {
				return back()->with('error', 'Vui lòng chọn ít nhất một sản phẩm để đặt.');
			}

			// Tạo đơn hàng trong transaction để an toàn dữ liệu
			$order = DB::transaction(function () use ($request, $cartItems, $userId) {
				$total = 0;

				$order = Order::create([
					'user_id' => $userId,
					'receiver_name' => $request->receiver_name,
					'phone' => $request->phone,
					'address' => $request->address,
					'total' => 0,
					'status' => 'pending', // chờ xác nhận
					'payment_method' => $request->payment_method, // Thêm payment_method
					'is_paid' => false, // COD và MOMO đều chưa thanh toán ban đầu
				]);

				foreach ($cartItems as $ci) {
					$sub = $ci->quantity * $ci->product->current_price;
					$total += $sub;

					OrderItem::create([
						'order_id' => $order->id,
						'product_id' => $ci->product_id,
						'qty' => $ci->quantity,
						'price' => $ci->product->current_price,
						'subtotal' => $sub,
					]);
				}

				// cập nhật tổng tiền
				$order->update(['total' => $total]);

				// Log thông tin order đã tạo
				\Log::info('Order created successfully', [
					'order_id' => $order->id,
					'payment_method' => $order->payment_method,
					'is_paid' => $order->is_paid,
					'total' => $total
				]);

				// Trừ kho sản phẩm - chỉ trừ kho cho COD, MOMO sẽ trừ kho khi thanh toán thành công
				if ($request->payment_method === 'COD') {
					foreach ($cartItems as $ci) {
						if ($ci->product) {
							$ci->product->decrement('stock', $ci->quantity);
						}
					}
				}

				// Xoá những item đã đặt khỏi giỏ hàng
				CartItem::whereIn('id', $cartItems->pluck('id'))->delete();

				return $order;
			});

			// Điều hướng về trang chi tiết đơn hàng của khách để theo dõi trạng thái
			return redirect()->route('orders.show', $order->id)->with('success', 'Đặt hàng thành công!');
		} catch (\Throwable $e) {
			\Log::error('Đặt hàng thất bại: '.$e->getMessage());
			return back()->with('error', 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.');
		}
	}

	// Trang thông báo đặt hàng thành công
	public function success(Order $order)
	{
		// Chỉ chủ đơn hoặc admin mới xem được
		abort_if($order->user_id !== Auth::id() && !Auth::user()?->is_admin, 403);
		
		// Kiểm tra kết quả thanh toán từ MOMO
		$resultCode = request('resultCode');
		$message = request('message');
		
		if (request('payment') === 'success' || $resultCode !== null) {
			\Log::info('Order Success - Payment Callback', [
				'order_id' => $order->id,
				'current_status' => $order->status,
				'is_paid' => $order->is_paid,
				'result_code' => $resultCode,
				'message' => $message
			]);
			
			// Kiểm tra resultCode từ MOMO
			if ($resultCode === '0' || $resultCode === 0) {
				// ✅ Thanh toán thành công
				if ($order->status === 'pending' && !$order->is_paid) {
					$order->update([
						'status' => 'processing',
						'is_paid' => true,
						'payment_method' => 'MOMO',
						'payment_status' => 'paid'
					]);
					
					// Trừ kho sản phẩm khi MOMO thanh toán thành công
					$orderItems = $order->items()->with('product')->get();
					foreach ($orderItems as $orderItem) {
						if ($orderItem->product) {
							$orderItem->product->decrement('stock', $orderItem->qty);
						}
					}
					
					// Tạo record payment với thông tin MOMO
					Payment::create([
						'order_id' => $order->id,
						'method' => 'MOMO',
						'amount' => $order->total,
						'status' => 'paid'
					]);
					
					\Log::info('Order Success - Order Updated', [
						'order_id' => $order->id,
						'new_status' => 'processing',
						'is_paid' => true,
						'payment_status' => 'paid',
						'payment_record_created' => true,
						'stock_reduced' => true
					]);
				}
				
				// Set session để hiển thị thành công
				session(['payment_success' => true]);
				session(['payment_message' => $message ? urldecode($message) : 'Thanh toán thành công!']);
			} else {
				// ❌ Thanh toán thất bại
				\Log::warning('Order Success - Payment Failed', [
					'order_id' => $order->id,
					'result_code' => $resultCode,
					'message' => $message
				]);
				
				// Xóa đơn hàng tạm thời nếu thanh toán thất bại
				if ($order->status === 'pending' && !$order->is_paid) {
					$order->delete();
					\Log::info('Order Success - Order Deleted Due to Payment Failure', [
						'order_id' => $order->id,
						'result_code' => $resultCode
					]);
				}
				
				// Set session để hiển thị thất bại
				session(['payment_success' => false]);
				session(['payment_message' => $message ? urldecode($message) : 'Thanh toán thất bại!']);
			}
		} else {
			// Nếu không có thông tin thanh toán, kiểm tra trạng thái đơn hàng
			if ($order->is_paid) {
				session(['payment_success' => true]);
				session(['payment_message' => 'Đơn hàng đã được thanh toán thành công!']);
			} else {
				session(['payment_success' => false]);
				session(['payment_message' => 'Đơn hàng chưa được thanh toán.']);
			}
		}
		
		return view('customer.payment.success', compact('order'));
	}

	// Danh sách đơn hàng của khách hàng hiện tại
	public function index(Request $request)
	{
		$userId = Auth::id();
		
		// Lấy các tham số từ request
		$q = trim((string) $request->query('q', ''));
		$status = $request->query('status');
		$priceRange = $request->query('price_range');
		$dateFrom = $request->query('date_from');
		$dateTo = $request->query('date_to');
		
		$orders = Order::where('user_id', $userId)
			// Tìm kiếm theo từ khóa
			->when($q !== '', function ($query) use ($q) {
				$query->where(function ($sub) use ($q) {
					$kw = "%".trim($q)."%";
					$sub->where('id', trim($q))
						->orWhere('receiver_name', 'like', $kw)
						->orWhere('phone', 'like', $kw)
						->orWhere('address', 'like', $kw)
						->orWhereHas('items.product', function ($q2) use ($kw) {
							$q2->where('name', 'like', $kw);
						});
				});
			})
			// Lọc theo trạng thái
			->when($status, function ($query) use ($status) {
				$query->where('status', $status);
			})
			// Lọc theo khoảng giá
			->when($priceRange, function ($query) use ($priceRange) {
				if ($priceRange === '0-100000') {
					$query->where('total', '<', 100000);
				} elseif ($priceRange === '100000-500000') {
					$query->whereBetween('total', [100000, 500000]);
				} elseif ($priceRange === '500000-1000000') {
					$query->whereBetween('total', [500000, 1000000]);
				} elseif ($priceRange === '1000000+') {
					$query->where('total', '>', 1000000);
				}
			})
			// Lọc theo ngày từ
			->when($dateFrom, function ($query) use ($dateFrom) {
				// Chuyển đổi từ dd/mm/yyyy sang yyyy-mm-dd
				$date = \DateTime::createFromFormat('d/m/Y', $dateFrom);
				if ($date) {
					$query->whereDate('created_at', '>=', $date->format('Y-m-d'));
				}
			})
			// Lọc theo ngày đến
			->when($dateTo, function ($query) use ($dateTo) {
				// Chuyển đổi từ dd/mm/yyyy sang yyyy-mm-dd
				$date = \DateTime::createFromFormat('d/m/Y', $dateTo);
				if ($date) {
					$query->whereDate('created_at', '<=', $date->format('Y-m-d'));
				}
			})
			->orderByDesc('created_at')
			->paginate(10)
			->withQueryString();
			
		return view('shop.orders.index', compact('orders', 'q', 'status', 'priceRange', 'dateFrom', 'dateTo'));
	}

	// Xem chi tiết đơn hàng (customer)
	public function show(Order $order)
	{
		abort_if($order->user_id !== Auth::id() && !Auth::user()?->is_admin, 403);
		$order->load(['items.product', 'reviews']);
		return view('shop.orders.show', compact('order'));
	}

	// Hủy đơn hàng khi trạng thái đang chờ xác nhận
	public function cancel(Order $order)
	{
		abort_if($order->user_id !== Auth::id(), 403);

		// Chuẩn hoá trạng thái để nhận diện "chờ xác nhận" ở nhiều biến thể
		$statusNormalized = str_replace(['_', '-'], ' ', mb_strtolower(trim($order->status), 'UTF-8'));
		$pendingVariants = ['pending', 'cho xac nhan', 'chờ xác nhận'];

		// Chỉ cho phép hủy nếu là "chờ xác nhận"
		if (!in_array($statusNormalized, $pendingVariants, true)) {
			return back()->with('error', 'Chỉ có thể hủy đơn khi đang chờ xác nhận.');
		}

		$order->update(['status' => 'cancelled']);
		
		// Hoàn lại tồn kho khi hủy đơn
		$this->restoreProductStock($order);
		
		return back()->with('success', 'Đã hủy đơn hàng thành công.');
	}

	// Tạo đơn hàng mới (hỗ trợ JSON response cho MOMO payment)
	public function store(Request $request)
	{
		\Log::info('Order Store Request', $request->all());
		
		// Validate input từ form đặt hàng
		$request->validate([
			'receiver_name' => 'required|string|max:255',
			'phone' => 'required|string|max:20',
			'address' => 'required|string|max:255',
			'items' => 'required|array|min:1', // danh sách cart_item_id
			'items.*' => 'integer|exists:cart_items,id',
			'payment_method' => 'required|string|in:COD,MOMO', // Bắt buộc phải có payment_method
		]);

		// Log payment method để debug
		\Log::info('Payment method received', [
			'payment_method' => $request->payment_method,
			'has_payment_method' => $request->has('payment_method'),
			'filled_payment_method' => $request->filled('payment_method')
		]);

		try {
			$userId = Auth::id();
			\Log::info('Creating order for user', ['user_id' => $userId]);

			// Lấy giỏ hàng của user để đảm bảo chỉ đặt sản phẩm của chính mình
			$cart = Cart::where('user_id', $userId)->first();
			
			if (!$cart) {
				\Log::warning('No cart found for user', ['user_id' => $userId]);
				return response()->json([
					'success' => false,
					'message' => 'Giỏ hàng của bạn đang trống.'
				], 400);
			}

			\Log::info('Found cart', ['cart_id' => $cart->id, 'user_id' => $userId]);

			$cartItems = CartItem::with('product')
				->where('cart_id', $cart->id)
				->whereIn('id', $request->items)
				->get();

			\Log::info('Found cart items', [
				'count' => $cartItems->count(), 
				'items' => $cartItems->pluck('id')->toArray(),
				'cart_items_details' => $cartItems->map(function($item) {
					return [
						'id' => $item->id,
						'product_id' => $item->product_id,
						'quantity' => $item->quantity,
						'product_exists' => $item->product ? true : false,
						'product_name' => $item->product ? $item->product->name : 'N/A',
						'product_price' => $item->product ? $item->product->current_price : 'N/A'
					];
				})->toArray()
			]);

			// Nếu không có item hợp lệ
			if ($cartItems->isEmpty()) {
				\Log::warning('No valid cart items', ['requested_items' => $request->items]);
				return response()->json([
					'success' => false,
					'message' => 'Vui lòng chọn ít nhất một sản phẩm để đặt.'
				], 400);
			}

			// Tạo đơn hàng trong transaction để an toàn dữ liệu
			$order = DB::transaction(function () use ($request, $cartItems, $userId) {
				$total = 0;

				$orderData = [
					'user_id' => $userId,
					'receiver_name' => $request->receiver_name,
					'phone' => $request->phone,
					'address' => $request->address,
					'status' => 'pending',
					'total' => 0, // Sẽ cập nhật sau
				];

				// Thêm payment_method (đã được validate required)
				$orderData['payment_method'] = $request->payment_method;
				// COD và MOMO đều chưa thanh toán ban đầu (MOMO sẽ cập nhật sau khi thanh toán thành công)
				$orderData['is_paid'] = false;

				$order = Order::create($orderData);

				\Log::info('Created order', [
					'order_id' => $order->id,
					'payment_method' => $order->payment_method,
					'is_paid' => $order->is_paid,
					'order_data' => $orderData
				]);

				// Tạo order items và tính tổng
				foreach ($cartItems as $cartItem) {
					// Kiểm tra product có tồn tại không
					if (!$cartItem->product) {
						\Log::error('Product not found for cart item', [
							'cart_item_id' => $cartItem->id,
							'product_id' => $cartItem->product_id
						]);
						throw new \Exception('Sản phẩm không tồn tại hoặc đã bị xóa');
					}

					$currentPrice = $cartItem->product->current_price;
					if (!$currentPrice || $currentPrice <= 0) {
						\Log::error('Invalid product price', [
							'cart_item_id' => $cartItem->id,
							'product_id' => $cartItem->product_id,
							'original_price' => $cartItem->product->original_price,
							'discounted_price' => $cartItem->product->discounted_price,
							'current_price' => $currentPrice
						]);
						throw new \Exception('Giá sản phẩm không hợp lệ');
					}

					$subtotal = $cartItem->quantity * $currentPrice;
					$total += $subtotal;

					OrderItem::create([
						'order_id' => $order->id,
						'product_id' => $cartItem->product_id,
						'qty' => $cartItem->quantity,
						'price' => $currentPrice,
						'subtotal' => $subtotal,
					]);
				}

				// Cập nhật tổng tiền
				$order->update(['total' => $total]);

				\Log::info('Updated order total', ['order_id' => $order->id, 'total' => $total]);

				// Tạo payment record nếu là MOMO
				if ($request->payment_method === 'MOMO') {
					$payment = Payment::create([
						'order_id' => $order->id,
						'payment_method' => 'MOMO',
						'amount' => $total,
						'status' => 'pending',
					]);
					
					\Log::info('Created payment', ['payment_id' => $payment->id, 'order_id' => $order->id]);
				}

				return $order;
			});

			// Xóa các cart items đã đặt hàng
			CartItem::whereIn('id', $request->items)->delete();

			\Log::info('Order created successfully', ['order_id' => $order->id, 'total' => $order->total]);

			return response()->json([
				'success' => true,
				'order_id' => $order->id,
				'total_amount' => $order->total,
				'message' => 'Đơn hàng đã được tạo thành công.'
			]);

		} catch (\Exception $e) {
			\Log::error('Order Creation Error', [
				'user_id' => Auth::id(),
				'error' => $e->getMessage(),
				'trace' => $e->getTraceAsString()
			]);

			return response()->json([
				'success' => false,
				'message' => 'Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại.'
			], 500);
		}
	}

	// Hoàn lại tồn kho khi hủy đơn hàng
	private function restoreProductStock(Order $order)
	{
		try {
			$order->load('items.product');
			
			foreach ($order->items as $item) {
				$product = $item->product;
				if ($product) {
					// Hoàn lại số lượng đã trừ
					$product->increment('stock', $item->qty);
					
					\Log::info('Stock restored for product', [
						'product_id' => $product->id,
						'product_name' => $product->name,
						'quantity_restored' => $item->qty,
						'new_stock' => $product->fresh()->stock
					]);
				}
			}
			
			\Log::info('Product stock restored for cancelled order', [
				'order_id' => $order->id,
				'items_count' => $order->items->count()
			]);
		} catch (\Exception $e) {
			\Log::error('Failed to restore product stock', [
				'order_id' => $order->id,
				'error' => $e->getMessage()
			]);
		}
	}
}