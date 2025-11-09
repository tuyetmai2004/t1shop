<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    /**
     * Chuyển hướng sang Google OAuth với redirect_uri CHẮC CHẮN khớp config.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->redirectUrl(config('services.google.redirect'))
            ->redirect();
    }

    /**
     * Nhận callback từ Google, tạo/đăng nhập user.
     */
    public function callback()
    {
        try {
            // stateless để tránh lỗi state ở môi trường local
            $g = Socialite::driver('google')
                ->redirectUrl(config('services.google.redirect'))
                ->stateless()
                ->user();

            $email  = $g->getEmail();
            $name   = $g->getName() ?: ($email ? Str::before($email, '@') : 'User');
            $gid    = (string) $g->getId();
            $avatar = $g->getAvatar();

            // Một số account có thể không trả email nếu scope thiếu: báo lỗi rõ ràng
            if (!$email) {
                return redirect()->route('home')
                    ->with('error', 'Google không trả về email. Hãy thử lại và đảm bảo đã cho phép chia sẻ email.');
            }

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'              => $name,
                    'password'          => bcrypt(Str::random(32)),
                    'email_verified_at' => now(),
                    'google_id'         => $gid,
                    'google_avatar'     => $avatar,
                ]
            );

            // Cập nhật nếu user cũ chưa có thông tin Google
            $dirty = false;
            if (empty($user->google_id)) { $user->google_id = $gid; $dirty = true; }
            if (empty($user->google_avatar) && $avatar) { $user->google_avatar = $avatar; $dirty = true; }
            if ($dirty) $user->save();

            Auth::login($user, remember: true);
            return redirect()->intended('/');
        } catch (Throwable $e) {
            // Ghi log nếu cần: \Log::error('Google OAuth error', ['msg' => $e->getMessage()]);
            return redirect()->route('home')->with('error',
                'Đăng nhập Google thất bại: '.$e->getMessage().' (hãy kiểm tra redirect_uri, client id/secret và thử lại)'
            );
        }
    }

    /**
     * (Tuỳ chọn) Logout chuẩn.
     */
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}
