<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Services\LoginVerificationService;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            // Kiểm tra xác thực email/lần đầu: nếu chưa có email_verified_at hoặc chưa có log xác thực thành công
            /** @var LoginVerificationService $verificationService */
            $verificationService = app(LoginVerificationService::class);
            $hasSuccessfulVerification = $verificationService->hasSuccessfulVerification($user);

            if (is_null($user->email_verified_at) || !$hasSuccessfulVerification) {
                // Gửi mã xác thực qua email và chuyển hướng sang trang nhập mã, đăng xuất tạm thời
                $result = $verificationService->sendVerificationCode($user, $request->ip(), $request->userAgent());
                if ($result['success']) {
                    Session::put('pending_verification_user_id', $user->id);
                    Session::put('verification_message', $result['message']);
                    Auth::logout();
                    return redirect()->route('login.verification')
                        ->with('success', 'Vui lòng kiểm tra email để xác thực trước khi đăng nhập.');
                } else {
                    Auth::logout();
                    return back()->withErrors(['email' => $result['message']]);
                }
            }

            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công! Chào mừng Admin.');
            }
            
            return redirect()->intended('/')
                ->with('success', 'Đăng nhập thành công!');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->withInput($request->only('email'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required'
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'terms.required' => 'Vui lòng đồng ý với điều khoản sử dụng.'
        ]);

        // Tạo user mới
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false // Mặc định là user thường
        ]);

        // Gửi OTP xác thực (giống như đăng nhập)
        $verificationService = app(LoginVerificationService::class);
        $result = $verificationService->sendVerificationCode(
            $user,
            $request->ip(),
            $request->userAgent()
        );

        if ($result['success']) {
            // Lưu thông tin user vào session để xác thực
            Session::put('pending_verification_user_id', $user->id);
            Session::put('verification_message', 'Vui lòng xác thực OTP để hoàn tất đăng ký tài khoản.');
            
            // Chuyển hướng đến trang nhập mã xác thực (dùng chung với đăng nhập)
            return redirect()->route('login.verification')
                ->with('success', 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực OTP.');
        } else {
            // Nếu gửi mail thất bại, hiển thị lỗi
            return back()->withErrors(['email' => $result['message']]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Đăng xuất thành công!');
    }
}
