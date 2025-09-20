<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'method',
        'amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'response_time' => 'datetime',
    ];

    // Quan hệ với Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Scope để lọc theo trạng thái
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope để lọc theo phương thức thanh toán
    public function scopePaymentMethod($query, $method)
    {
        return $query->where('method', $method);
    }

    // Kiểm tra thanh toán thành công
    public function isSuccess()
    {
        return $this->status === 'success';
    }

    // Kiểm tra thanh toán đang chờ
    public function isPending()
    {
        return $this->status === 'pending';
    }

    // Kiểm tra thanh toán thất bại
    public function isFailed()
    {
        return $this->status === 'failed';
    }
}
