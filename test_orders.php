<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing orders payment status...\n";

$orders = App\Models\Order::take(5)->get(['id', 'payment_status', 'is_paid', 'payment_method']);

foreach ($orders as $order) {
    echo "Order {$order->id}: ";
    echo "payment_status=" . ($order->payment_status ?? 'NULL') . ", ";
    echo "is_paid=" . ($order->is_paid ? 'true' : 'false') . ", ";
    echo "payment_method=" . ($order->payment_method ?? 'NULL') . "\n";
}

echo "\nTotal orders: " . App\Models\Order::count() . "\n";

// Update null payment_status to 'pending'
$nullPaymentStatusCount = App\Models\Order::whereNull('payment_status')->count();
echo "Orders with null payment_status: $nullPaymentStatusCount\n";

if ($nullPaymentStatusCount > 0) {
    echo "Updating null payment_status to 'pending'...\n";
    App\Models\Order::whereNull('payment_status')->update(['payment_status' => 'pending']);
    echo "Updated $nullPaymentStatusCount orders\n";
}