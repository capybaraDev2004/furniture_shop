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
        Schema::table('payments', function (Blueprint $table) {
            // Đổi tên cột method thành payment_method để nhất quán
            $table->renameColumn('method', 'payment_method');
            
            // Thêm các trường cần thiết cho MOMO
            $table->string('momo_order_id')->nullable()->after('payment_method');
            $table->string('momo_request_id')->nullable()->after('momo_order_id');
            $table->string('momo_trans_id')->nullable()->after('momo_request_id');
            $table->text('order_info')->nullable()->after('amount');
            $table->string('bank_code')->nullable()->after('order_info');
            $table->string('pay_type')->nullable()->after('bank_code');
            $table->string('order_type')->nullable()->after('pay_type');
            $table->text('message')->nullable()->after('order_type');
            $table->text('local_message')->nullable()->after('message');
            $table->string('error_code')->nullable()->after('local_message');
            $table->timestamp('response_time')->nullable()->after('error_code');
            $table->text('extra_data')->nullable()->after('response_time');
            $table->text('momo_signature')->nullable()->after('extra_data');
            $table->text('partner_signature')->nullable()->after('momo_signature');
            $table->string('return_url')->nullable()->after('partner_signature');
            $table->string('notify_url')->nullable()->after('return_url');
            
            // Thêm indexes
            $table->index(['momo_order_id', 'momo_request_id']);
            $table->index(['status', 'payment_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Xóa các trường đã thêm
            $table->dropColumn([
                'momo_order_id',
                'momo_request_id', 
                'momo_trans_id',
                'order_info',
                'bank_code',
                'pay_type',
                'order_type',
                'message',
                'local_message',
                'error_code',
                'response_time',
                'extra_data',
                'momo_signature',
                'partner_signature',
                'return_url',
                'notify_url'
            ]);
            
            // Đổi lại tên cột
            $table->renameColumn('payment_method', 'method');
            
            // Xóa indexes
            $table->dropIndex(['momo_order_id', 'momo_request_id']);
            $table->dropIndex(['status', 'payment_method']);
        });
    }
};