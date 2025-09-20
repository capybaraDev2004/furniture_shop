<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Thêm các trường MOMO
            $table->string('momo_request_id')->nullable()->after('is_paid');
            $table->string('momo_order_id')->nullable()->after('momo_request_id');
            $table->string('payment_status')->default('pending')->after('momo_order_id'); // pending, paid, failed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['momo_request_id', 'momo_order_id', 'payment_status']);
        });
    }
};
