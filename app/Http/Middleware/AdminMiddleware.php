<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra user đã đăng nhập chưa
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Kiểm tra user có phải admin không
        if (!Auth::user()->is_admin) {
            abort(403, 'Bạn không có quyền truy cập trang này');
        }

        return $next($request);
    }
}

