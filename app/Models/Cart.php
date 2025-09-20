<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    /**
     * Quan hệ với User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ với CartItem
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Tính tổng số lượng sản phẩm trong giỏ hàng
     */
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }

    /**
     * Tính tổng tiền giỏ hàng
     */
    public function getTotalAmountAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    /**
     * Kiểm tra xem giỏ hàng có trống không
     */
    public function getIsEmptyAttribute()
    {
        return $this->items->isEmpty();
    }
}
