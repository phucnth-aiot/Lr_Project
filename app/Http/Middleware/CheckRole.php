<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        if(! $user ){
            abort(403, "Bạn chưa đăng nhập");
        }

        if(!$user->role_id) {
            abort(403, "Tài khoản không có vai trò hợp lệ");
        }

        $user_role =$user->role->role_name ?? null;
        if(!in_array($user_role,$roles)){
            echo "Role hiện tại: " . $user_role . PHP_EOL;
            abort(403, "Bạn không có quyền truy cập trang này");
        }

        return $next($request);
    }
}
