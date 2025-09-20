<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'original_price',
        'discounted_price',
        'discount_percentage',
        'description',
        'stock',
        'image',
        'slug',
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'discount_percentage' => 'integer',
        'stock' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Quan hệ với CartItem
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    
    /**
     * Quan hệ với Review
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Lấy giá hiện tại (có thể là giá gốc hoặc giá khuyến mãi)
     */
    public function getCurrentPriceAttribute()
    {
        return $this->discounted_price ?? $this->original_price;
    }

    /**
     * Kiểm tra xem sản phẩm có khuyến mãi không
     */
    public function getHasDiscountAttribute()
    {
        return !is_null($this->discounted_price) && $this->discounted_price < $this->original_price;
    }

    /**
     * Tính phần trăm giảm giá
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->has_discount) {
            return round((($this->original_price - $this->discounted_price) / $this->original_price) * 100);
        }
        return 0;
    }
    
    /**
     * Lấy điểm đánh giá trung bình
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->approved()->avg('rating') ?? 0;
    }
    
    /**
     * Lấy số lượng đánh giá
     */
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->approved()->count();
    }

}

