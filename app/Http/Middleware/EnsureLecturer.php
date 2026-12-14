<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLecturer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user?->is_active && $user->isLecturer() && $user->lecturer, 403, 'Cần tài khoản giảng viên có hồ sơ.');
        if (! $request->isMethodSafe()) {
            abort_unless($user->lecturer->status === 'Đang công tác', 403, 'Hồ sơ giảng viên hiện chỉ được xem.');
        }

        return $next($request);
    }
}
