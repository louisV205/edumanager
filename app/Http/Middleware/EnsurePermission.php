<?php

namespace App\Http\Middleware;

use App\Services\RbacService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsurePermission
{
    public function __construct(public RbacService $rbac) {}

    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active || ! $this->rbac->userHasPermission($user, $permission)) {
            throw new HttpException(403, 'Bạn không có quyền thực hiện chức năng này.');
        }

        return $next($request);
    }
}
