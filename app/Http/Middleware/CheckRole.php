<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();

        // Nếu chưa đăng nhập → redirect login
        if (!$user) {
            return redirect()->route('login');
        }

        // ✅ Nếu là admin → luôn được phép truy cập mọi route
        if ($user->role === 'admin') {
            return $next($request);
        }

        // ✅ Nếu yêu cầu route dành cho role cụ thể mà user không có
        if ($user->role !== $role) {
            abort(403, 'Bạn không có quyền truy cập vào trang này.');
        }

        return $next($request);
    }
}
