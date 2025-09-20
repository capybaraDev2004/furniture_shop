<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LoginVerificationService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';
    protected $verificationService;

    /**
     * Tạo instance mới của controller
     */
    public function __construct(LoginVerificationService $verificationService)
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
        $this->verificationService = $verificationService;
    }

    /**
     * Xử lý đăng nhập thành công
     */
    protected function authenticated(Request $request, $user)
    {
        // Kiểm tra xem user đã từng xác thực thành công chưa
        $hasSuccessfulVerification = $this->verificationService->hasSuccessfulVerification($user);
        
        if ($hasSuccessfulVerification) {
            // User đã từng xác thực thành công -> đăng nhập luôn
            \Log::info("User {$user->email} đăng nhập thành công (đã xác thực trước đó)");
            return redirect()->intended($this->redirectTo);
        } else {
            // User chưa từng xác thực -> cần xác thực lần đầu
            $result = $this->verificationService->sendVerificationCode(
                $user,
                $request->ip(),
                $request->userAgent()
            );

            if ($result['success']) {
                // Lưu thông tin user vào session để xác thực
                Session::put('pending_verification_user_id', $user->id);
                Session::put('verification_message', $result['message']);
                
                // Đăng xuất user tạm thời
                Auth::logout();
                
                // Chuyển hướng đến trang nhập mã xác thực
                return redirect()->route('login.verification');
            } else {
                // Nếu gửi mail thất bại, đăng xuất và hiển thị lỗi
                Auth::logout();
                return back()->withErrors(['email' => $result['message']]);
            }
        }
    }

    /**
     * Hiển thị form nhập mã xác thực
     */
    public function showVerificationForm()
    {
        if (!Session::has('pending_verification_user_id')) {
            return redirect()->route('login');
        }

        $userId = Session::get('pending_verification_user_id');
        $user = \App\Models\User::find($userId);
        
        if (!$user) {
            Session::forget(['pending_verification_user_id', 'verification_message']);
            return redirect()->route('login');
        }

        $verificationInfo = $this->verificationService->getUserVerificationInfo($user);

        return view('auth.login-verification', compact('user', 'verificationInfo'));
    }

    /**
     * Xử lý xác thực mã
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'verification_code' => 'required|string|size:6'
        ]);

        $userId = Session::get('pending_verification_user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Phiên làm việc không hợp lệ, vui lòng đăng nhập lại'
            ]);
        }

        $result = $this->verificationService->verifyCode(
            $userId, 
            $request->verification_code
        );

        if ($result['success']) {
            // Xóa session tạm thời
            Session::forget(['pending_verification_user_id', 'verification_message']);
            
            // Đăng nhập user
            $user = \App\Models\User::find($userId);
            // Nếu chưa có thời gian xác thực email thì cập nhật ngay lúc xác thực OTP thành công
            if (is_null($user->email_verified_at)) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
            Auth::login($user);
            
            // Ghi log đăng nhập
            \Log::info("User {$user->email} đăng nhập thành công với xác thực 2FA");
            
            // Trả về thông báo thành công và URL điều hướng
            return response()->json([
                'success' => true,
                'message' => 'Xác thực thành công! Vui lòng chờ, chúng tôi sẽ điều hướng bạn trong giây lát...',
                'redirect_url' => $this->redirectTo,
                'user_name' => $user->name
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }

    /**
     * Gửi lại mã xác thực
     */
    public function resendCode()
    {
        $userId = Session::get('pending_verification_user_id');
        
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy user']);
        }

        $user = \App\Models\User::find($userId);
        
        if (!$user) {
            Session::forget(['pending_verification_user_id', 'verification_message']);
            return response()->json(['success' => false, 'message' => 'User không tồn tại']);
        }

        $result = $this->verificationService->sendVerificationCode(
            $user,
            request()->ip(),
            request()->userAgent()
        );

        return response()->json($result);
    }

    /**
     * Hủy quá trình xác thực
     */
    public function cancelVerification()
    {
        Session::forget(['pending_verification_user_id', 'verification_message']);
        return redirect()->route('login');
    }
}
