<?php

namespace Tests\Unit;

use App\Http\Middleware\EnsurePermission;
use App\Models\User;
use App\Services\RbacService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

class RbacPermissionUnitTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    public function test_handle_allows_request_when_user_is_active_and_has_permission(): void
    {
        // Arrange
        $user = new User(['username' => 'GV00128', 'role' => 'giang_vien', 'is_active' => true]);
        $request = Request::create('/giang-vien/nhap-diem', 'GET');
        $request->setUserResolver(fn (): User => $user);

        $rbac = Mockery::mock(RbacService::class);
        $rbac->shouldReceive('userHasPermission')
            ->once()
            ->with($user, 'grades.edit')
            ->andReturn(true);

        $middleware = new EnsurePermission($rbac);
        $nextCalled = false;

        // Act
        $response = $middleware->handle($request, function () use (&$nextCalled): Response {
            $nextCalled = true;

            return new Response('OK', 200);
        }, 'grades.edit');

        // Assert
        $this->assertTrue($nextCalled);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_handle_throws_403_and_never_calls_next_when_permission_is_denied(): void
    {
        // Arrange
        $user = new User(['username' => '22A10001', 'role' => 'sinh_vien', 'is_active' => true]);
        $request = Request::create('/giang-vien/nhap-diem', 'POST');
        $request->setUserResolver(fn (): User => $user);

        $rbac = Mockery::mock(RbacService::class);
        $rbac->shouldReceive('userHasPermission')
            ->once()
            ->with($user, 'grades.edit')
            ->andReturn(false);

        $middleware = new EnsurePermission($rbac);
        $nextCalled = false;

        // Act & Assert
        try {
            $middleware->handle($request, function () use (&$nextCalled): Response {
                $nextCalled = true;

                return new Response('OK', 200);
            }, 'grades.edit');
            $this->fail('Kỳ vọng HttpException 403 nhưng không ném ngoại lệ.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
            $this->assertFalse($nextCalled);
        }
    }

    public function test_handle_blocks_inactive_user_without_querying_permissions(): void
    {
        // Arrange
        $user = new User(['username' => 'GV00128', 'role' => 'giang_vien', 'is_active' => false]);
        $request = Request::create('/giang-vien/nhap-diem', 'GET');
        $request->setUserResolver(fn (): User => $user);

        $rbac = Mockery::mock(RbacService::class);
        $rbac->shouldNotReceive('userHasPermission');

        $middleware = new EnsurePermission($rbac);

        // Act & Assert
        $this->expectException(HttpException::class);
        $middleware->handle($request, fn (): Response => new Response('OK', 200), 'grades.edit');
    }

    public function test_handle_blocks_guest_user_without_querying_permissions(): void
    {
        // Arrange
        $request = Request::create('/admin/hoc-ky', 'GET');
        $request->setUserResolver(fn (): ?User => null);

        $rbac = Mockery::mock(RbacService::class);
        $rbac->shouldNotReceive('userHasPermission');

        $middleware = new EnsurePermission($rbac);

        // Act & Assert
        $this->expectException(HttpException::class);
        $middleware->handle($request, fn (): Response => new Response('OK', 200), 'semesters.manage');
    }
}
