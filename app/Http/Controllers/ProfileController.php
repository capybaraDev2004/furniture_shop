<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Xử lý đổi mật khẩu cho người dùng đang đăng nhập
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        // Validate dữ liệu nhập
        $validated = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($validated['current_password'], $user->password)) {
            $message = 'Mật khẩu hiện tại không đúng.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        // Cập nhật mật khẩu mới
        $user->password = Hash::make($validated['password']);
        $user->save();

        $message = 'Đổi mật khẩu thành công!';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        return back()->with('success', $message);
    }
}


