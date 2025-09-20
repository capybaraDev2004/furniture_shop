<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginVerification extends Model
{
    use HasFactory;

    /**
     * Các thuộc tính có thể gán hàng loạt
     */
    protected $fillable = [
        'user_id',
        'verification_code',
        'expires_at',
        'is_used',
        'ip_address',
        'user_agent'
    ];

    /**
     * Các thuộc tính được cast
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    /**
     * Quan hệ với User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kiểm tra xem mã có còn hiệu lực không
     */
    public function isValid()
    {
        return !$this->is_used && $this->expires_at->isFuture();
    }

    /**
     * Đánh dấu mã đã được sử dụng
     */
    public function markAsUsed()
    {
        $this->update(['is_used' => true]);
    }

    /**
     * Tạo mã xác thực mới
     */
    public static function generateCode($userId, $ipAddress = null, $userAgent = null)
    {
        // Tạo mã 6 số ngẫu nhiên
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Thời gian hết hạn (10 phút)
        $expiresAt = now()->addMinutes(10);

        return self::create([
            'user_id' => $userId,
            'verification_code' => $code,
            'expires_at' => $expiresAt,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'is_used' => false
        ]);
    }
}
