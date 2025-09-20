<?php
/**
 * Script kiểm tra order và user
 * Chạy: php check_order_user.php
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use App\Models\User;

echo "=== KIỂM TRA ORDER VÀ USER ===\n\n";

try {
    // Kiểm tra order 69
    $order = Order::find(69);
    if ($order) {
        echo "1. Order 69:\n";
        echo "   - ID: {$order->id}\n";
        echo "   - User ID: {$order->user_id}\n";
        echo "   - Status: {$order->status}\n";
        echo "   - Is Paid: " . ($order->is_paid ? 'true' : 'false') . "\n";
        echo "   - Payment Method: {$order->payment_method}\n";
        echo "   - Total: " . number_format($order->total) . " VNĐ\n";
        echo "   - Created: {$order->created_at}\n\n";
        
        // Kiểm tra user
        if ($order->user_id) {
            $user = User::find($order->user_id);
            if ($user) {
                echo "2. User {$order->user_id}:\n";
                echo "   - ID: {$user->id}\n";
                echo "   - Name: {$user->name}\n";
                echo "   - Email: {$user->email}\n";
                echo "   - Created: {$user->created_at}\n\n";
            } else {
                echo "2. User {$order->user_id}: NOT FOUND\n\n";
            }
        } else {
            echo "2. Order không có user_id\n\n";
        }
    } else {
        echo "1. Order 69: NOT FOUND\n\n";
    }
    
    // Kiểm tra tất cả orders gần đây
    echo "3. Orders gần đây:\n";
    $recentOrders = Order::orderBy('created_at', 'desc')->limit(5)->get();
    foreach ($recentOrders as $order) {
        echo "   - Order #{$order->id}: User {$order->user_id}, Status: {$order->status}, Paid: " . ($order->is_paid ? 'Yes' : 'No') . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== KIỂM TRA HOÀN THÀNH ===\n";
?>
