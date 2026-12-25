<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RbacService
{
    /**
     * Danh sách quyền chuẩn theo quy ước "tainguyen.hanhdong".
     *
     * @var array<string, string>
     */
    public const PERMISSIONS = [
        'users.manage' => 'Quản lý tài khoản người dùng',
        'profiles.manage' => 'Quản lý hồ sơ sinh viên và giảng viên',
        'courses.manage' => 'Quản lý danh mục môn học',
        'semesters.manage' => 'Quản lý học kỳ',
        'sections.manage' => 'Quản lý lớp học phần và phân công giảng viên',
        'sections.view' => 'Xem danh sách lớp học phần được phân công',
        'schedules.manage' => 'Quản lý và sắp xếp lịch học',
        'schedules.view' => 'Xem thời khóa biểu',
        'schedules.request' => 'Gửi yêu cầu điều chỉnh lịch học',
        'enrollments.manage' => 'Đăng ký và hủy học phần',
        'enrollments.review' => 'Quản lý đợt đăng ký và lớp nguyện vọng',
        'grades.edit' => 'Nhập và gửi duyệt điểm lớp học phần phụ trách',
        'grades.view' => 'Xem kết quả học tập và bảng điểm',
        'tuition.manage' => 'Cấu hình đơn giá, chốt và đối soát học phí',
        'tuition.pay' => 'Xem công nợ và gửi thanh toán học phí',
        'notifications.manage' => 'Tạo và phát hành thông báo',
        'notifications.view' => 'Xem thông báo',
        'profile.view' => 'Xem và cập nhật thông tin liên hệ cá nhân',
    ];

    /**
     * Ma trận gán quyền mặc định cho từng vai trò.
     *
     * @var array<string, list<string>>
     */
    public const ROLE_PERMISSIONS = [
        'admin' => [
            'users.manage',
            'profiles.manage',
            'courses.manage',
            'semesters.manage',
            'sections.manage',
            'schedules.manage',
            'schedules.view',
            'enrollments.review',
            'grades.view',
            'tuition.manage',
            'notifications.manage',
            'notifications.view',
            'profile.view',
        ],
        'giang_vien' => [
            'grades.edit',
            'grades.view',
            'sections.view',
            'schedules.view',
            'schedules.request',
            'notifications.view',
            'profile.view',
        ],
        'sinh_vien' => [
            'enrollments.manage',
            'grades.view',
            'tuition.pay',
            'schedules.view',
            'notifications.view',
            'profile.view',
        ],
    ];

    /**
     * Kiểm tra quyền động từ cơ sở dữ liệu theo vai trò của người dùng.
     */
    public function userHasPermission(User $user, string $permissionCode): bool
    {
        if (! $user->is_active || $permissionCode === '') {
            return false;
        }

        if (! $this->hasDynamicRbacTables()) {
            return in_array($permissionCode, self::ROLE_PERMISSIONS[$user->role] ?? [], true);
        }

        $roleIds = $this->resolveUserRoleIds($user);
        if ($roleIds === []) {
            return false;
        }

        return DB::table('role_permissions')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->whereIn('role_permissions.role_id', $roleIds)
            ->where('permissions.code', $permissionCode)
            ->exists();
    }

    /**
     * Lấy danh sách mã quyền hiện có của người dùng.
     *
     * @return list<string>
     */
    public function permissionsForUser(User $user): array
    {
        if (! $user->is_active) {
            return [];
        }

        if (! $this->hasDynamicRbacTables()) {
            return self::ROLE_PERMISSIONS[$user->role] ?? [];
        }

        $roleIds = $this->resolveUserRoleIds($user);
        if ($roleIds === []) {
            return [];
        }

        return DB::table('role_permissions')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->whereIn('role_permissions.role_id', $roleIds)
            ->distinct()
            ->orderBy('permissions.code')
            ->pluck('permissions.code')
            ->all();
    }

    /**
     * Seed đầy đủ Permissions, RolePermissions và đồng bộ UserRoles.
     */
    public function syncDefaultMatrix(): void
    {
        foreach (self::PERMISSIONS as $code => $description) {
            Permission::updateOrCreate(
                ['code' => $code],
                ['description' => $description]
            );
        }

        $permissionIdsByCode = Permission::pluck('id', 'code');

        foreach (self::ROLE_PERMISSIONS as $roleName => $codes) {
            $role = Role::where('name', $roleName)->first();
            if (! $role) {
                continue;
            }

            $ids = collect($codes)
                ->map(fn (string $code): ?int => $permissionIdsByCode[$code] ?? null)
                ->filter()
                ->values()
                ->all();

            $role->permissions()->sync($ids);
        }

        if (Schema::hasTable('user_roles')) {
            $roleIdsByName = Role::pluck('id', 'name');
            foreach (User::all(['id', 'role_id', 'role']) as $user) {
                $roleId = $user->role_id ?? ($roleIdsByName[$user->role] ?? null);
                if ($roleId) {
                    DB::table('user_roles')->insertOrIgnore([
                        'user_id' => $user->id,
                        'role_id' => $roleId,
                    ]);
                }
            }
        }
    }

    /**
     * Đồng bộ vai trò chính của một tài khoản vào bảng trung gian user_roles.
     */
    public function syncUserRole(User $user): void
    {
        if (! Schema::hasTable('user_roles')) {
            return;
        }

        $roleId = $user->role_id ?? Role::where('name', $user->role)->value('id');
        if ($roleId) {
            $user->roles()->sync([$roleId]);
        }
    }

    /**
     * @return list<int>
     */
    private function resolveUserRoleIds(User $user): array
    {
        if ($this->hasUserRolesTable()) {
            $assigned = DB::table('user_roles')
                ->where('user_id', $user->id)
                ->pluck('role_id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            if ($assigned !== []) {
                return $assigned;
            }
        }

        if ($user->role_id) {
            return [(int) $user->role_id];
        }

        $fallbackId = Role::where('name', $user->role)->value('id');

        return $fallbackId ? [(int) $fallbackId] : [];
    }

    private function hasDynamicRbacTables(): bool
    {
        return $this->memoizeSchemaCheck('rbac.has_tables', fn (): bool => Schema::hasTable('permissions')
            && Schema::hasTable('role_permissions')
            && DB::table('permissions')->exists());
    }

    private function hasUserRolesTable(): bool
    {
        return $this->memoizeSchemaCheck('rbac.has_user_roles', fn (): bool => Schema::hasTable('user_roles'));
    }

    private function memoizeSchemaCheck(string $prefix, callable $resolver): bool
    {
        $request = app()->bound('request') ? app('request') : null;
        $key = $prefix.'.'.DB::getDefaultConnection().'.'.DB::getDriverName();

        if ($request && $request->attributes->has($key)) {
            return (bool) $request->attributes->get($key);
        }

        $result = $resolver();
        $request?->attributes->set($key, $result);

        return $result;
    }
}
