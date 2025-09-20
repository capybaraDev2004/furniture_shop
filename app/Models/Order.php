<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
	use HasFactory;
	protected $fillable = [
		'user_id',
		'receiver_name',
		'phone', 
		'address',
		'total',
		'status',
		'payment_method',
		'is_paid',
		'momo_request_id',
		'momo_order_id',
		'payment_status'
	];

	public function user(){ return $this->belongsTo(User::class); }
	public function items(){ return $this->hasMany(OrderItem::class); }
	public function payment(){ return $this->hasOne(Payment::class); }
	public function payments(){ return $this->hasMany(Payment::class); }
	public function reviews(){ return $this->hasMany(Review::class); }

	/**
	 * Nhãn tiếng Việt cho trạng thái đơn hàng
	 */
	public function getStatusLabelAttribute(): string
	{
		$map = [
			'pending' => 'Chờ thanh toán',
			'shipping' => 'Chờ vận chuyển',
			'delivered' => 'Đã giao',
			'cancelled' => 'Hủy đơn',
		];
		return $map[$this->status] ?? ($this->status ? ucfirst((string) $this->status) : 'Chưa xác định');
	}

	/**
	 * Lớp màu badge Bootstrap theo trạng thái
	 */
	public function getStatusBadgeClassAttribute(): string
	{
		$map = [
			'pending' => 'warning',
			'shipping' => 'info',
			'delivered' => 'success',
			'cancelled' => 'danger',
		];
		return $map[$this->status] ?? 'secondary';
	}

	/**
	 * Nhãn tiếng Việt cho hình thức thanh toán
	 */
	public function getPaymentMethodLabelAttribute(): string
	{
		$map = [
			'COD' => 'Tiền mặt (COD)',
			'MOMO' => 'Ví điện tử MoMo',
			'VNPAY' => 'Ngân hàng (VNPay)',
			// Keep backward compatibility
			'TIEN_MAT' => 'Tiền mặt',
			'NGAN_HANG' => 'Ngân hàng',
			'VI_DIEN_TU' => 'Ví điện tử',
		];
		return $map[$this->payment_method] ?? ($this->payment_method ?? 'Chưa xác định');
	}

	/**
	 * Nhãn tiếng Việt cho trạng thái thanh toán
	 */
	public function getPaymentStatusLabelAttribute(): string
	{
		$map = [
			'pending' => 'Chờ thanh toán',
			'paid' => 'Đã thanh toán',
			'failed' => 'Thanh toán thất bại',
		];
		return $map[$this->payment_status] ?? ($this->payment_status ?? 'Chưa xác định');
	}

	/**
	 * Lớp màu badge cho trạng thái thanh toán
	 */
	public function getPaymentStatusBadgeClassAttribute(): string
	{
		$map = [
			'pending' => 'warning',
			'paid' => 'success',
			'failed' => 'danger',
		];
		return $map[$this->payment_status] ?? 'secondary';
	}

	/**
	 * Kiểm tra đơn hàng đã được thanh toán chưa
	 */
	public function isPaid(): bool
	{
		return $this->payment_status === 'paid';
	}

	/**
	 * Kiểm tra đơn hàng có thể thanh toán lại không
	 */
	public function canPayAgain(): bool
	{
		return in_array($this->payment_status, ['pending', 'failed']);
	}
}