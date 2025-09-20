<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MOMOPaymentService
{
    private $partnerCode;
    private $accessKey;
    private $secretKey;
    private $endpoint;
    private $returnUrl;
    private $notifyUrl;

    public function __construct()
    {
        $this->partnerCode = config('momo.partner_code');
        $this->accessKey = config('momo.access_key');
        $this->secretKey = config('momo.secret_key');
        $this->endpoint = config('momo.endpoint');
        $this->returnUrl = config('momo.return_url');
        $this->notifyUrl = config('momo.notify_url');
    }

    /**
     * Khởi tạo thanh toán MOMO ATM
     */
    public function initPayment($orderId, $amount, $orderInfo = 'Thanh toán đơn hàng', $bankCode = 'SML')
    {
        try {
            $order = Order::findOrFail($orderId);
            
            // Tạo request ID duy nhất
            $requestId = time() . rand(1000, 9999);
            $momoOrderId = 'ORDER_' . $orderId . '_' . time();
            
            // Chuẩn bị dữ liệu gửi đến MOMO (format mới)
            $data = [
                'partnerCode' => $this->partnerCode,
                'accessKey' => $this->accessKey,
                'requestId' => $requestId,
                'amount' => (string)$amount,
                'orderId' => $momoOrderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $this->returnUrl . '?order_id=' . $orderId,
                'ipnUrl' => $this->notifyUrl,
                'extraData' => '',
                'requestType' => 'payWithATM',
                'lang' => 'vi'
            ];

            // Tạo chữ ký
            $rawHash = $this->createRawHash($data);
            $signature = hash_hmac('sha256', $rawHash, $this->secretKey);
            $data['signature'] = $signature;

            // Log dữ liệu gửi đi
            Log::info('MOMO Payment Request Data', [
                'endpoint' => $this->endpoint,
                'data' => $data,
                'raw_hash' => $rawHash,
                'signature' => $signature
            ]);

            // Gửi request đến MOMO
            $response = Http::timeout(30)->post($this->endpoint, $data);
            
            // Log response chi tiết
            Log::info('MOMO Payment Response', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
                'successful' => $response->successful()
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                
                Log::info('MOMO Payment Response JSON', [
                    'result' => $result,
                    'has_pay_url' => isset($result['payUrl'])
                ]);
                
                if (isset($result['payUrl'])) {
                     // Lưu thông tin thanh toán vào database
                     $payment = Payment::create([
                         'order_id' => $orderId,
                         'payment_method' => 'MOMO',
                         'momo_order_id' => $momoOrderId,
                         'momo_request_id' => $requestId,
                         'amount' => $amount,
                         'status' => 'pending',
                         'order_info' => $orderInfo,
                         'bank_code' => $bankCode,
                         'return_url' => $data['redirectUrl'],
                         'notify_url' => $this->notifyUrl,
                         'partner_signature' => $signature,
                     ]);

                    Log::info('MOMO Payment Init Success', [
                        'order_id' => $orderId,
                        'payment_id' => $payment->id,
                        'momo_order_id' => $momoOrderId,
                        'amount' => $amount
                    ]);

                    return [
                        'success' => true,
                        'pay_url' => $result['payUrl'],
                        'payment_id' => $payment->id,
                        'momo_order_id' => $momoOrderId
                    ];
                } else {
                    Log::error('MOMO Payment Init Failed - No PayURL', [
                        'order_id' => $orderId,
                        'response' => $result
                    ]);
                    
                    return [
                        'success' => false,
                        'message' => 'Không thể tạo link thanh toán MOMO'
                    ];
                }
            } else {
                Log::error('MOMO Payment Init Failed - HTTP Error', [
                    'order_id' => $orderId,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return [
                    'success' => false,
                    'message' => 'Lỗi kết nối đến MOMO'
                ];
            }
        } catch (\Exception $e) {
            Log::error('MOMO Payment Init Exception', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Có lỗi xảy ra khi khởi tạo thanh toán'
            ];
        }
    }

    /**
     * Xử lý callback từ MOMO
     */
    public function handleCallback($request)
    {
        try {
            $partnerCode = $request->input('partnerCode');
            $accessKey = $request->input('accessKey');
            $requestId = $request->input('requestId');
            $amount = $request->input('amount');
            $orderId = $request->input('orderId');
            $orderInfo = $request->input('orderInfo');
            $orderType = $request->input('orderType');
            $transId = $request->input('transId');
            $message = $request->input('message');
            $localMessage = $request->input('localMessage');
            $responseTime = $request->input('responseTime');
            $errorCode = $request->input('errorCode');
            $payType = $request->input('payType');
            $extraData = $request->input('extraData');
            $momoSignature = $request->input('signature');

            // Tìm payment record
            $payment = Payment::where('momo_order_id', $orderId)
                            ->where('momo_request_id', $requestId)
                            ->first();

            if (!$payment) {
                Log::error('MOMO Callback - Payment not found', [
                    'momo_order_id' => $orderId,
                    'request_id' => $requestId
                ]);
                return false;
            }

            // Tạo chữ ký để verify
            $rawHash = "partnerCode={$partnerCode}&accessKey={$accessKey}&requestId={$requestId}&amount={$amount}&orderId={$orderId}&orderInfo={$orderInfo}&orderType={$orderType}&transId={$transId}&message={$message}&localMessage={$localMessage}&responseTime={$responseTime}&errorCode={$errorCode}&payType={$payType}&extraData={$extraData}";
            $partnerSignature = hash_hmac('sha256', $rawHash, $this->secretKey);

            // Cập nhật thông tin payment
            $payment->update([
                'momo_trans_id' => $transId,
                'pay_type' => $payType,
                'order_type' => $orderType,
                'message' => $message,
                'local_message' => $localMessage,
                'error_code' => $errorCode,
                'response_time' => $responseTime,
                'extra_data' => $extraData,
                'momo_signature' => $momoSignature,
                'partner_signature' => $partnerSignature,
            ]);

            // Kiểm tra chữ ký
            if ($momoSignature === $partnerSignature) {
                if ($errorCode == '0') {
                    // Thanh toán thành công
                    $payment->update(['status' => 'success']);
                    $this->updateOrderStatus($payment->order_id, 'confirmed');
                    $this->updateProductStock($payment->order_id, 'decrease');
                    
                    Log::info('MOMO Payment Success', [
                        'payment_id' => $payment->id,
                        'order_id' => $payment->order_id,
                        'trans_id' => $transId
                    ]);
                    
                    return true;
                } else {
                    // Thanh toán thất bại
                    $payment->update(['status' => 'failed']);
                    $this->updateOrderStatus($payment->order_id, 'cancelled');
                    $this->refundStock($payment->order_id);
                    
                    Log::warning('MOMO Payment Failed', [
                        'payment_id' => $payment->id,
                        'order_id' => $payment->order_id,
                        'error_code' => $errorCode,
                        'message' => $message
                    ]);
                    
                    return false;
                }
            } else {
                Log::error('MOMO Callback - Invalid Signature', [
                    'payment_id' => $payment->id,
                    'momo_signature' => $momoSignature,
                    'partner_signature' => $partnerSignature
                ]);
                
                return false;
            }
        } catch (\Exception $e) {
            Log::error('MOMO Callback Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return false;
        }
    }

    /**
     * Xử lý IPN từ MOMO
     */
    public function handleIPN($request)
    {
        // IPN có cùng logic với callback
        return $this->handleCallback($request);
    }

    /**
     * Tạo raw hash cho chữ ký
     */
    private function createRawHash($data)
    {
        return "partnerCode={$data['partnerCode']}&accessKey={$data['accessKey']}&requestId={$data['requestId']}&amount={$data['amount']}&orderId={$data['orderId']}&orderInfo={$data['orderInfo']}&redirectUrl={$data['redirectUrl']}&ipnUrl={$data['ipnUrl']}&extraData={$data['extraData']}&requestType={$data['requestType']}&lang={$data['lang']}";
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    private function updateOrderStatus($orderId, $status)
    {
        try {
            $order = Order::findOrFail($orderId);
            $order->update(['status' => $status]);
            
            Log::info('Order Status Updated', [
                'order_id' => $orderId,
                'status' => $status
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update order status', [
                'order_id' => $orderId,
                'status' => $status,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Cập nhật tồn kho sản phẩm
     */
    private function updateProductStock($orderId, $action)
    {
        try {
            $order = Order::with('items.product')->findOrFail($orderId);
            
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($action === 'decrease') {
                    // Trừ tồn kho khi đặt hàng thành công
                    $product->decrement('stock', $item->quantity);
                } elseif ($action === 'increase') {
                    // Hoàn lại tồn kho khi hủy đơn
                    $product->increment('stock', $item->quantity);
                }
            }
            
            Log::info('Product Stock Updated', [
                'order_id' => $orderId,
                'action' => $action
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update product stock', [
                'order_id' => $orderId,
                'action' => $action,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Hoàn lại tồn kho khi hủy đơn
     */
    public function refundStock($orderId)
    {
        $this->updateProductStock($orderId, 'increase');
    }
}
