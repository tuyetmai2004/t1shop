<?php

// app/Http/Middleware/AdminOnly.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || Gate::denies('admin')) {
            abort(403, 'Bạn không có quyền truy cập khu vực quản trị.');
        }
        return $next($request);
    }
}
