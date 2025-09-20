<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
	/** @use HasFactory,<\Database\Factories\UserFactory> */
	use HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'email',
		'password',
		'is_admin',
		'role', // thêm role để có thể cập nhật
		'google_id',
		'avatar',
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var list<string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'password' => 'hashed',
			'is_admin' => 'boolean',
		];
	}

	/**
	 * Quan hệ với LoginVerification
	 */
	public function loginVerifications()
	{
		return $this->hasMany(LoginVerification::class);
	}

	/**
	 * Lấy mã xác thực đăng nhập mới nhất còn hiệu lực
	 */
	public function getActiveVerification()
	{
		return $this->loginVerifications()
			->where('expires_at', '>', now())
			->where('is_used', false)
			->latest()
			->first();
	}

	/**
	 * Quan hệ với Cart
	 */
	public function cart()
	{
		return $this->hasOne(Cart::class);
	}

	/**
	 * Lấy hoặc tạo giỏ hàng cho user
	 */
	public function getOrCreateCart()
	{
		return $this->cart()->firstOrCreate();
	}

	/**
	 * Quan hệ với Order (để thống kê số đơn đã đặt)
	 */
	public function orders()
	{
		return $this->hasMany(Order::class);
	}

    /**
     * Danh sách sản phẩm yêu thích
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

	/**
	 * Danh sách địa chỉ của người dùng
	 */
	public function addresses()
	{
		return $this->hasMany(\App\Models\Address::class);
	}
}