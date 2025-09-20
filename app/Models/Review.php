<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'product_id', 
        'order_id',
        'rating',
        'comment',
        'is_approved'
    ];
    
    protected $casts = [
        'is_approved' => 'boolean',
        'rating' => 'integer'
    ];
    
    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Quan hệ với Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Quan hệ với Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    // Scope để lọc đánh giá đã duyệt
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
    
    // Scope để lọc theo sản phẩm
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }
    
    // Scope để lọc theo user
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    
    // Kiểm tra đánh giá có hợp lệ không (1-5 sao)
    public function isValidRating()
    {
        return $this->rating >= 1 && $this->rating <= 5;
    }
    
    // Lấy text mô tả rating
    public function getRatingTextAttribute()
    {
        $texts = [
            1 => 'Rất không hài lòng',
            2 => 'Không hài lòng', 
            3 => 'Bình thường',
            4 => 'Hài lòng',
            5 => 'Rất hài lòng'
        ];
        
        return $texts[$this->rating] ?? 'Không xác định';
    }
}
