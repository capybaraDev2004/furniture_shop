<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\LoginVerification;
use App\Models\User;

// Lưu ý: cần cài "laravel/socialite" và cấu hình services.php
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Điều hướng sang Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Xử lý callback từ Google
    public function callback(Request $request)
    {
        try {
            // Lấy thông tin user từ Google
            $googleUser = Socialite::driver('google')->user();

            // Tìm user theo google_id hoặc email
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if (!$user) {
                // Tạo user mới nếu chưa tồn tại
                $user = User::create([
                    'name' => $googleUser->getName(), // tên hiển thị chính xác từ Google
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(str()->random(16)), // mật khẩu ngẫu nhiên
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'is_admin' => false,
                ]);
            } else {
                // Cập nhật google_id/avatar nếu cần
                $user->update([
                    'google_id' => $user->google_id ?: $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                    'name' => $googleUser->getName() ?: $user->name, // luôn đồng bộ tên hiển thị Google
                ]);
            }

            // Mặc định xác thực email ngay khi đăng nhập thành công bằng Google
            if (is_null($user->email_verified_at)) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            // Đăng nhập
            Auth::login($user, true);

            // Ghi log vào bảng login_verifications để lưu vết đăng nhập Google thành công
            // Lưu ý: dùng mã đặc biệt "GOOGLE_OAUTH" và đánh dấu is_used = true
            // (để thể hiện đã xác thực email qua Google trong lần đăng nhập này)
            try {
                LoginVerification::create([
                    'user_id' => $user->id,
                    'verification_code' => 'GOOGLE_OAUTH',
                    'expires_at' => now(), // thời điểm ghi nhận
                    'is_used' => true,
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 255), // tránh vượt quá độ dài cột
                ]);
            } catch (\Throwable $logEx) {
                // Không chặn login nếu ghi log lỗi; chỉ ghi lại để theo dõi
                Log::warning('Cannot write login_verifications for Google login: '.$logEx->getMessage());
            }

            // Điều hướng theo vai trò
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập Google thành công!');
            }

            return redirect()->intended(route('shop.home'))->with('success', 'Đăng nhập Google thành công!');
        } catch (\Throwable $e) {
            Log::error('Google login error: '.$e->getMessage());
            return redirect()->route('login')->with('error', 'Không thể đăng nhập bằng Google. Vui lòng thử lại.');
        }
    }
}
