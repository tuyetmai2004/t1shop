<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Chưa đăng nhập → đẩy về trang login
        if (!$user) {
            return redirect()->route('login');
        }

        // Kiểm tra quyền admin
        $isAdmin = method_exists($user, 'isAdmin')
            ? $user->isAdmin()
            : (bool)($user->is_admin ?? false);

        if (!$isAdmin) {
            // Không có quyền → trả 403 (hoặc bạn có thể redirect về home kèm flash)
            abort(403, 'Bạn không có quyền truy cập khu vực admin.');
            // hoặc: return redirect()->route('home')->with('error', 'Không có quyền.');
        }

        return $next($request);
    }
}
