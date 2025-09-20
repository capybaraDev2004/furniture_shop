<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'category',
        'sort_order',
        'is_active',
        'views'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'views' => 'integer'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at?->format('d/m/Y H:i');
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at?->format('d/m/Y H:i');
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views');
    }

    public function getCategoryLabelAttribute()
    {
        $labels = [
            'general' => 'Chung',
            'shipping' => 'Vận chuyển',
            'payment' => 'Thanh toán',
            'product' => 'Sản phẩm',
            'support' => 'Hỗ trợ'
        ];

        return $labels[$this->category] ?? 'Chung';
    }
}