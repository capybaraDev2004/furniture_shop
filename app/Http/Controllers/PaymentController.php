<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Address;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentController extends Controller
{
	// ==========================
	// Đặt cấu hình thông số MoMo test
	// ==========================
	private $endpoint = 'https://test-payment.momo.vn/v2/gateway/api/create';
	private $partnerCode = 'MOMOBKUN20180529';
	private $accessKey = 'klm05TvNBzhg7h7j';
	private $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

	/**
	 * Hiển thị trang thanh toán MoMo
	 */
	public function momo($orderId)
	{
		$order = Order::where('id', $orderId)
			->where('user_id', Auth::id())
			->firstOrFail();

		return view('customer.payment.momo', compact('order'));
	}

	/**
	 * Xử lý thanh toán MoMo theo cấu trúc mới
	 */
	public function momo_payment(Request $request)
	{
		// Lấy thông tin từ request
		$total_momo = $request->input('total_momo');
		$order_id = $request->input('order_id');
		
		// Validate dữ liệu đầu vào
		if (!$total_momo || !$order_id) {
			return redirect()->back()->with('error', 'Thiếu thông tin thanh toán');
		}

		// Kiểm tra đơn hàng có tồn tại và thuộc về user hiện tại
		$order = Order::where('id', $order_id)
			->where('user_id', Auth::id())
			->firstOrFail();

		// Cấu hình MoMo
		$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
		$partnerCode = 'MOMOBKUN20180529';
		$accessKey = 'klm05TvNBzhg7h7j';
		$secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
		
		$orderInfo = "Thanh toán đơn hàng #{$order->id}";
		$amount = (string) max(1000, (int) $total_momo); // Tối thiểu 1000 VNĐ
		$orderId = time() . "_" . $order->id; // Tạo orderId duy nhất
		$redirectUrl = url('/payment/momo/success'); // Trang thành công riêng
		$ipnUrl = url('/payment/momo/ipn'); // IPN endpoint
		$extraData = "";
		$requestId = time() . "_" . $order->id; // Request ID duy nhất
		$requestType = "payWithATM";

		// Tạo chuỗi hash để ký
		$rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . 
				   "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . 
				   "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . 
				   "&requestId=" . $requestId . "&requestType=" . $requestType;
		
		Log::info('MoMo rawHash for signature: ' . $rawHash);
		
		// Tạo chữ ký HMAC SHA256
		$signature = hash_hmac("sha256", $rawHash, $secretKey);

		// Chuẩn bị dữ liệu gửi đến MoMo
		$data = array(
			'partnerCode' => $partnerCode,
			'partnerName' => "Furniture Shop",
			"storeId" => "Store_01",
			'requestId' => $requestId,
			'amount' => $amount,
			'orderId' => $orderId,
			'orderInfo' => $orderInfo,
			'redirectUrl' => $redirectUrl,
			'ipnUrl' => $ipnUrl,
			'lang' => 'vi',
			'extraData' => $extraData,
			'requestType' => $requestType,
			'signature' => $signature
		);

		Log::info('MoMo request payload: ', $data);

		try {
			// Gửi request đến MoMo
			$result = $this->execPostRequest($endpoint, json_encode($data));
			$jsonResult = json_decode($result, true);

			Log::info('MoMo response:', $jsonResult);

			if (isset($jsonResult['payUrl']) && !empty($jsonResult['payUrl'])) {
				// Lưu thông tin MoMo vào đơn hàng
				$order->update([
					'momo_request_id' => $requestId,
					'momo_order_id' => $orderId,
					'payment_method' => 'MOMO'
				]);

				// Chuyển hướng đến trang thanh toán MoMo
				return redirect()->away($jsonResult['payUrl']);
			} else {
				$errorMsg = $jsonResult['message'] ?? 'MoMo không trả về payUrl';
				Log::error('MoMo payUrl missing', ['response' => $jsonResult]);
				return redirect()->back()->with('error', 'Không tạo được link thanh toán MoMo: ' . $errorMsg);
			}

		} catch (\Exception $e) {
			Log::error('MoMo request exception', ['error' => $e->getMessage()]);
			return redirect()->back()->with('error', 'Lỗi khi tạo thanh toán MoMo: ' . $e->getMessage());
		}
	}

		/**
	 * CALLBACK CHÍNH: MoMo redirect về đây sau thanh toán (GET)
	 * Xử lý callback và redirect về trang success
	 */
	public function callback(Request $request)
	{
		Log::info('=== MOMO CALLBACK RECEIVED ===', [
			'url' => $request->fullUrl(),
			'params' => $request->all()
		]);
		
		// Lấy thông tin từ callback URL
		$orderId = $request->input('orderId');         // dạng: {timestamp}_{orderId}
		$requestId = $request->input('requestId');
		$amount = $request->input('amount');
		$orderInfo = $request->input('orderInfo');
		$orderType = $request->input('orderType');
		$transId = $request->input('transId');
		$resultCode = $request->input('resultCode');   // 0 = success, 7002 = processing
		$message = $request->input('message');
		$payType = $request->input('payType');
		$responseTime = $request->input('responseTime');
		$extraData = $request->input('extraData');
		$signature = $request->input('signature');
		
		// Tìm đơn hàng
		$order = null;
		if ($orderId) {
			$parts = explode('_', $orderId);
			$realOrderId = end($parts);
			$order = Order::find($realOrderId);
		}

		// Xử lý kết quả thanh toán
		if ($order) {
			DB::transaction(function () use ($order, $orderId, $requestId, $transId, $amount, $orderInfo, $payType, $orderType, $message, $responseTime, $extraData, $signature, $resultCode) {
				
				// Lưu thông tin thanh toán vào bảng payments
				Payment::updateOrCreate(
					['order_id' => $order->id],
					[
						'method' => 'momo',
						'amount' => $amount ? (float) $amount : $order->total,
						'status' => $resultCode === '0' ? 'success' : 'processing',
						'momo_order_id' => $orderId,
						'momo_request_id' => $requestId,
						'momo_trans_id' => $transId,
						'momo_message' => $message,
						'momo_order_type' => $orderType,
						'momo_pay_type' => $payType,
						'momo_response_time' => $responseTime ? Carbon::createFromTimestamp($responseTime / 1000) : now(),
						'momo_extra_data' => $extraData,
						'momo_signature' => $signature,
						'created_at' => now(),
						'updated_at' => now()
					]
				);

				// Cập nhật trạng thái đơn hàng dựa trên resultCode
				if ($resultCode === '0') {
					// Thanh toán thành công
					$order->update([
						'status' => 'processing',
						'payment_status' => 'paid',
						'is_paid' => 1,
						'paid' => 1
					]);

					// Trừ tồn kho và xóa giỏ hàng
					$this->processOrderInventory($order);
					$this->clearCartAfterSuccess($order);
					
					Log::info('MOMO Payment Success', [
						'order_id' => $order->id,
						'result_code' => $resultCode,
						'trans_id' => $transId
					]);
				} elseif ($resultCode === '7002') {
					// Đang xử lý - cập nhật trạng thái
					$order->update([
						'status' => 'processing',
						'payment_status' => 'processing',
						'is_paid' => 0,
						'paid' => 0
					]);
					
					Log::info('MOMO Payment Processing', [
						'order_id' => $order->id,
						'result_code' => $resultCode,
						'message' => $message
					]);
				} else {
					// Thất bại
					$order->update([
						'status' => 'cancelled',
						'payment_status' => 'failed',
						'is_paid' => 0,
						'paid' => 0
					]);
					
					Log::warning('MOMO Payment Failed', [
						'order_id' => $order->id,
						'result_code' => $resultCode,
						'message' => $message
					]);
				}
			});
		}

		// Redirect về trang success với thông tin đơn hàng qua query parameter
		return redirect()->route('payment.momo.success', ['order' => $order->id ?? 0]);
	}

	/**
	 * Trang thông báo thành công riêng khi kết thúc MoMo pay
	 */
	public function success(Request $request)
	{
		$orderId = $request->input('order', $request->route('order'));
		
		// Tìm đơn hàng
		$order = null;
		if ($orderId) {
			$order = Order::find($orderId);
		}

		if (!$order) {
			return redirect('/')->with('error', 'Không tìm thấy đơn hàng');
		}

		// Lấy thông tin thanh toán mới nhất
		$payment = Payment::where('order_id', $order->id)->latest()->first();

		Log::info('=== MOMO SUCCESS PAGE ===', [
			'order_id' => $order->id,
			'payment_status' => $order->payment_status,
			'order_status' => $order->status
		]);

		// Hiển thị trang thành công
		return view('customer.payment.success', compact('order', 'payment'));
	}

	/**
	 * IPN: Server-to-server từ MoMo (không redirect)
	 */
	public function ipn(Request $request)
	{
		Log::info('=== MOMO IPN RECEIVED ===', $request->all());
		
		$resultCode = $request->input('resultCode');
		$orderId = $request->input('orderId');
		$transId = $request->input('transId');
		$amount = $request->input('amount');
		$message = $request->input('message');
		
		if ($orderId) {
			$parts = explode('_', $orderId);
			$realOrderId = end($parts);
			if ($order = Order::find($realOrderId)) {
				if ((string)$resultCode === '0') {
					// Thanh toán thành công qua IPN
					DB::transaction(function () use ($order, $orderId, $transId, $amount, $message) {
						$order->update([
							'status' => 'processing',
							'payment_status' => 'paid',
							'is_paid' => 1,
							'paid' => 1
						]);
						
						// Cập nhật thông tin thanh toán
						Payment::updateOrCreate(
							['order_id' => $order->id],
							[
								'method' => 'momo',
								'amount' => $amount ? (float) $amount : $order->total,
								'status' => 'success',
								'momo_order_id' => $orderId,
								'momo_trans_id' => $transId,
								'momo_message' => $message,
								'updated_at' => now()
							]
						);
						
						// Trừ kho và xóa giỏ hàng
						$this->processOrderInventory($order);
						$this->clearCartAfterSuccess($order);
					});
					
					Log::info('MOMO IPN Success', [
						'order_id' => $order->id,
						'result_code' => $request->input('resultCode'),
						'trans_id' => $transId
					]);
				} else {
					// Thất bại qua IPN
					$order->update([
						'status' => 'cancelled',
						'payment_status' => 'failed',
						'is_paid' => 0,
						'paid' => 0
					]);
					
					Payment::updateOrCreate(
						['order_id' => $order->id],
						[
							'method' => 'momo',
							'amount' => $amount ? (float) $amount : $order->total,
							'status' => 'failed',
							'momo_order_id' => $orderId,
							'momo_trans_id' => $transId,
							'momo_message' => $message,
							'updated_at' => now()
						]
					);
					
					Log::warning('MOMO IPN Failed', [
						'order_id' => $order->id,
						'result_code' => $request->input('resultCode'),
						'message' => $message
					]);
				}
			}
		}
		
		return response()->json(['resultCode' => 0, 'message' => 'Received']);
	}

	/**
	 * Hàm gửi POST request đến MoMo
	 */
	private function execPostRequest($url, $data)
	{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json; charset=UTF-8',
			'Content-Length: ' . strlen($data)
		));
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		
		$result = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		
		if (curl_errno($ch)) {
			Log::error('CURL Error: ' . curl_error($ch));
			curl_close($ch);
			throw new \Exception('CURL Error: ' . curl_error($ch));
		}
		
		curl_close($ch);
		
		if ($httpCode !== 200) {
			throw new \Exception('HTTP Error: ' . $httpCode);
		}
		
		return $result;
	}

	// Trừ tồn kho khi thanh toán thành công
	private function processOrderInventory($order)
	{
		try {
			$order->load('items.product');
			foreach ($order->items as $item) {
				$product = $item->product;
				if ($product) {
					if ($product->stock >= $item->qty) {
						$product->decrement('stock', $item->qty);
						Log::info('Stock reduced', [
							'product_id' => $product->id,
							'qty' => $item->qty,
							'new_stock' => $product->fresh()->stock
						]);
					} else {
						Log::warning('Insufficient stock', [
							'product_id' => $product->id,
							'need' => $item->qty,
							'remain' => $product->stock
						]);
					}
				}
			}
		} catch (\Exception $e) {
			Log::error('Inventory error', ['order_id' => $order->id, 'error' => $e->getMessage()]);
		}
	}

	// Xóa item khỏi giỏ sau khi thanh toán thành công
	private function clearCartAfterSuccess($order)
	{
		try {
			if ($order->user_id) {
				$user = \App\Models\User::find($order->user_id);
				if ($user) {
					$cart = $user->carts()->first();
					if ($cart) {
						$orderProductIds = $order->items->pluck('product_id')->toArray();
						CartItem::where('cart_id', $cart->id)
							->whereIn('product_id', $orderProductIds)
							->delete();
						Log::info('Cart cleared after payment', ['order_id' => $order->id, 'user_id' => $order->user_id]);
					}
				}
			}
		} catch (\Exception $e) {
			Log::error('Clear cart error', ['order_id' => $order->id, 'error' => $e->getMessage()]);
		}
	}
}