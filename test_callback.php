<?php
/**
 * Script test callback MOMO
 * Chạy: php test_callback.php
 */

echo "=== TEST MOMO CALLBACK ===\n\n";

// Test URL callback với parameters từ log
$callbackUrl = "http://127.0.0.1:8000/payment/momo/callback";
$params = [
    'partnerCode' => 'MOMOBKUN20180529',
    'orderId' => '1758296097_69',
    'requestId' => '68cd7821dd53c',
    'amount' => '4300000',
    'orderInfo' => 'Thanh toan don hang #69',
    'orderType' => 'momo_wallet',
    'transId' => '4579475215',
    'resultCode' => '0',
    'message' => 'Successful.',
    'payType' => 'napas',
    'responseTime' => '1758296142745',
    'extraData' => '',
    'signature' => '9ed2a2d092518a04b1ffc6febd0efec3db59ed7ce0ba4c48553d25041c314e2f'
];

$testUrl = $callbackUrl . '?' . http_build_query($params);

echo "1. Test URL:\n";
echo "   $testUrl\n\n";

echo "2. Parameters:\n";
foreach ($params as $key => $value) {
    echo "   - $key: $value\n";
}
echo "\n";

echo "3. Test với cURL:\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $testUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "   ❌ Lỗi cURL: $error\n";
} else {
    echo "   ✅ HTTP Code: $httpCode\n";
    echo "   ✅ Final URL: $finalUrl\n";
    echo "   ✅ Response Length: " . strlen($response) . " bytes\n";
    
    if (strpos($response, 'Thanh toán thành công') !== false) {
        echo "   ✅ SUCCESS: Tìm thấy thông báo thành công!\n";
    } else {
        echo "   ⚠️  WARNING: Không tìm thấy thông báo thành công\n";
    }
    
    if (strpos($response, 'orders/success') !== false) {
        echo "   ✅ SUCCESS: Redirect đến trang success!\n";
    } else {
        echo "   ⚠️  WARNING: Không redirect đến trang success\n";
    }
}

echo "\n=== TEST HOÀN THÀNH ===\n";
?>
