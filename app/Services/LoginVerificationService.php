<?php

namespace App\Services;

use App\Mail\LoginVerificationMail;
use App\Models\LoginVerification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class LoginVerificationService
{
    /**
     * Gửi mã xác thực đăng nhập qua email
     */
    public function sendVerificationCode(User $user, $ipAddress = null, $userAgent = null)
    {
        try {
            // Tạo mã xác thực mới
            $verification = LoginVerification::generateCode(
                $user->id, 
                $ipAddress, 
                $userAgent
            );

            // Gửi email xác thực
            Mail::to($user->email)->send(new LoginVerificationMail(
                $verification->verification_code,
                $user->name,
                now()->format('d/m/Y H:i:s')
            ));

            // Lưu vào cache để kiểm tra nhanh
            $cacheKey = "login_verification_{$user->id}";
            Cache::put($cacheKey, $verification->verification_code, 600); // 10 phút

            return [
                'success' => true,
                'message' => 'Mã xác thực đã được gửi đến email của bạn',
                'verification_id' => $verification->id
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Không thể gửi mã xác thực: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Xác thực mã đăng nhập
     */
    public function verifyCode($userId, $code)
    {
        try {
            // Tìm mã xác thực
            $verification = LoginVerification::where('user_id', $userId)
                ->where('verification_code', $code)
                ->where('expires_at', '>', now())
                ->where('is_used', false)
                ->first();

            if (!$verification) {
                return [
                    'success' => false,
                    'message' => 'Mã xác thực không hợp lệ hoặc đã hết hạn'
                ];
            }

            // Đánh dấu mã đã được sử dụng
            $verification->markAsUsed();

            // Xóa cache
            $cacheKey = "login_verification_{$userId}";
            Cache::forget($cacheKey);

            return [
                'success' => true,
                'message' => 'Xác thực thành công',
                'verification' => $verification
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi xác thực: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Kiểm tra xem user có cần xác thực không
     */
    public function needsVerification(User $user)
    {
        // Kiểm tra xem có mã xác thực đang chờ không
        $activeVerification = $user->getActiveVerification();
        
        if ($activeVerification) {
            // Kiểm tra xem có cần gửi lại mã không (sau 2 phút)
            $lastSent = $activeVerification->created_at;
            if ($lastSent->diffInMinutes(now()) >= 2) {
                return true;
            }
        }

        return false;
    }

    /**
     * Kiểm tra xem user đã từng xác thực thành công chưa
     */
    public function hasSuccessfulVerification(User $user)
    {
        // Kiểm tra xem user đã từng có mã xác thực được sử dụng thành công chưa
        $successfulVerification = LoginVerification::where('user_id', $user->id)
            ->where('is_used', true)
            ->exists();
        
        return $successfulVerification;
    }

    /**
     * Xóa các mã xác thực cũ và đã sử dụng
     */
    public function cleanupExpiredCodes()
    {
        // Xóa mã đã hết hạn
        LoginVerification::where('expires_at', '<', now())->delete();
        
        // Xóa mã đã sử dụng cũ hơn 1 ngày
        LoginVerification::where('is_used', true)
            ->where('updated_at', '<', now()->subDay())
            ->delete();
    }

    /**
     * Lấy thông tin xác thực của user
     */
    public function getUserVerificationInfo(User $user)
    {
        $verification = $user->getActiveVerification();
        
        if (!$verification) {
            return null;
        }

        return [
            'id' => $verification->id,
            'expires_at' => $verification->expires_at->format('d/m/Y H:i:s'),
            'remaining_time' => $verification->expires_at->diffInSeconds(now()),
            'can_resend' => $verification->created_at->diffInMinutes(now()) >= 2
        ];
    }
}
