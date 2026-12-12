<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user?->isStudent() && $user->is_active, 403, 'Tài khoản không có quyền truy cập dành cho sinh viên.');
        abort_unless($user->student, 403, 'Tài khoản chưa được liên kết với hồ sơ sinh viên.');

        return $next($request);
    }
}
