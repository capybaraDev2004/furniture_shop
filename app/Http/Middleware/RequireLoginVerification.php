<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Services\LoginVerificationService;

class RequireLoginVerification
{
    /**
     * Service xử lý verification
     */
    protected $verificationService;

    /**
     * Tạo instance mới của middleware
     */
    public function __construct(LoginVerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    /**
     * Xử lý request
     */
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra xem user đã đăng nhập chưa
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Kiểm tra xem user đã từng xác thực thành công chưa
        $hasSuccessfulVerification = $this->verificationService->hasSuccessfulVerification($user);
        
        if (!$hasSuccessfulVerification) {
            // User chưa từng xác thực -> cần xác thực lần đầu
            Session::put('pending_verification_user_id', $user->id);
            Session::put('verification_message', 'Đây là lần đăng nhập đầu tiên, vui lòng xác thực để tiếp tục');
            
            // Đăng xuất user tạm thời
            Auth::logout();
            
            // Chuyển hướng đến trang xác thực
            return redirect()->route('login.verification');
        }

        return $next($request);
    }
}
