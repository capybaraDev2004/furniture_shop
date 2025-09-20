<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'type',
        'status',
        'views',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Scope để lấy tin tức đã xuất bản
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now());
    }

    // Scope để lấy tin tức theo loại
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Tự động tạo slug từ title
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = \Str::slug($value);
    }

    // Format ngày xuất bản
    public function getFormattedPublishedAtAttribute()
    {
        return $this->published_at ? $this->published_at->format('d/m/Y H:i') : null;
    }

    // Format ngày tạo
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    // Tăng lượt xem
    public function incrementViews()
    {
        $this->increment('views');
    }

    // Lấy tin tức liên quan (cùng loại)
    public function relatedNews($limit = 3)
    {
        return static::published()
                    ->where('type', $this->type)
                    ->where('id', '!=', $this->id)
                    ->latest('published_at')
                    ->limit($limit)
                    ->get();
    }
}
