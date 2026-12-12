<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveUserRequest;
use App\Models\AdminActivity;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'giang_vien', 'sinh_vien'])],
            'is_active' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $query = User::with(['student', 'lecturer'])->orderByDesc('id');

        if (!empty($filters['q'])) {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($search) => $search->whereLike('username', $keyword)
                ->orWhereLike('name', $keyword)->orWhereLike('email', $keyword));
        }
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }
        if (isset($filters['is_active'])) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->paginate(10);

        return response()->json([
            'data' => $users->getCollection()->map(fn (User $user) => $this->data($user, $request->user())),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'total' => $users->total(),
                'system_total' => User::count(),
            ],
        ]);
    }

    public function show(Request $request, User $user): JsonResponse
    {
        return response()->json(['data' => $this->data($user, $request->user())]);
    }

    public function store(SaveUserRequest $request): JsonResponse
    {
        $user = $this->write($request, null, fn () => $this->save(new User, $request->validated()));

        return response()->json(['data' => $this->data($user, $request->user()), 'message' => 'Đã tạo tài khoản.'], 201);
    }

    public function update(SaveUserRequest $request, User $user): JsonResponse
    {
        $values = $request->validated();
        $user = $this->write($request, $user, function (User $target) use ($values, $request) {
            $roleChanged = $target->role !== $values['role'];
            $willBeActive = (bool) $values['is_active'];

            if ($target->is($request->user()) && ($roleChanged || !$willBeActive)) {
                throw ValidationException::withMessages(['role' => 'Bạn không thể tự khóa hoặc đổi vai trò tài khoản đang đăng nhập.']);
            }
            if ($roleChanged && $this->hasProfile($target)) {
                throw ValidationException::withMessages(['role' => 'Tài khoản đã gắn với hồ sơ sinh viên hoặc giảng viên.']);
            }

            $revokeSessions = $roleChanged || !$willBeActive || !empty($values['password']);
            $this->save($target, $values);
            if ($revokeSessions) {
                $this->revokeSessions($target, $request);
            }

            return $target;
        });

        return response()->json(['data' => $this->data($user, $request->user()), 'message' => 'Đã cập nhật tài khoản.']);
    }

    public function status(Request $request, User $user): JsonResponse
    {
        $values = $request->validate(['is_active' => ['required', 'boolean']], [
            'is_active.required' => 'Vui lòng chọn trạng thái tài khoản.',
            'is_active.boolean' => 'Trạng thái tài khoản không hợp lệ.',
        ]);
        $active = (bool) $values['is_active'];
        $user = $this->write($request, $user, function (User $target) use ($request, $active) {
            if (!$active && $target->is($request->user())) {
                throw ValidationException::withMessages(['is_active' => 'Bạn không thể tự khóa tài khoản đang đăng nhập.']);
            }
            $target->update(['is_active' => $active]);
            if (!$active) {
                $this->revokeSessions($target, $request);
            }

            return $target;
        });

        return response()->json([
            'data' => $this->data($user, $request->user()),
            'message' => $active ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.',
        ]);
    }

    public function password(Request $request, User $user): JsonResponse
    {
        $values = $request->validate([
            'password' => SaveUserRequest::passwordRules(),
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.max' => 'Mật khẩu tối đa 72 ký tự.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.letters' => 'Mật khẩu phải có ít nhất một chữ cái.',
            'password.numbers' => 'Mật khẩu phải có ít nhất một chữ số.',
        ]);

        $this->write($request, $user, function (User $target) use ($request, $values) {
            $target->update(['password' => Hash::make($values['password'])]);
            $this->revokeSessions($target, $request);
        });

        return response()->json(['message' => 'Đã đặt lại mật khẩu.']);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->write($request, $user, function (User $target) use ($request) {
            if ($target->is($request->user())) {
                throw ValidationException::withMessages(['user' => 'Bạn không thể tự xóa tài khoản đang đăng nhập.']);
            }
            if ($this->hasProfile($target) || $target->notifications()->exists()
                || Notification::where('created_by_user_id', $target->id)->exists()) {
                throw ValidationException::withMessages(['user' => 'Tài khoản có hồ sơ hoặc dữ liệu liên quan. Hãy khóa tài khoản để giữ dữ liệu.']);
            }

            $this->revokeSessions($target, $request);
            $target->delete();
        });

        return response()->json(['message' => 'Đã xóa tài khoản.']);
    }

    private function save(User $user, array $values): User
    {
        $values['role_id'] = Role::where('name', $values['role'])->firstOrFail()->id;
        if (empty($values['password'])) {
            unset($values['password']);
        } else {
            $values['password'] = Hash::make($values['password']);
        }
        $user->fill($values);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return $user;
    }

    private function write(Request $request, ?User $user, Closure $operation): mixed
    {
        try {
            $result = DB::transaction(function () use ($request, $user, $operation) {
                $ids = array_filter([$request->user()->id, $user?->id]);
                $accounts = User::whereKey($ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $actor = $accounts->get($request->user()->id);
                abort_unless($actor?->isAdmin() && $actor->is_active, 403, 'Bạn không có quyền quản trị.');

                $target = $user ? $accounts->get($user->id) : null;
                abort_if($user && $target === null, 404, 'Không tìm thấy tài khoản.');
                $result = $target ? $operation($target) : $operation();

                $event = $request->route()->getName();
                if ($event === 'admin.users.status') {
                    $event = $request->boolean('is_active') ? 'admin.users.unlock' : 'admin.users.lock';
                }
                AdminActivity::record($actor, $event, $result instanceof User ? $result : $target);

                return $result;
            }, 3);
            Log::info('Cập nhật quản trị tài khoản', [
                'route' => $request->route()->getName(),
                'admin_id' => $request->user()->id,
                'user_id' => $user?->id ?? ($result instanceof User ? $result->id : null),
            ]);

            return $result;
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'Tên đăng nhập hoặc email đã được sử dụng.']);
        } catch (QueryException $error) {
            Log::error('Lỗi CSDL khi xử lý tài khoản', [
                'route' => $request->route()->getName(),
                'admin_id' => $request->user()->id,
                'sqlstate' => $error->getCode(),
            ]);
            abort(500, 'Chưa thể lưu thay đổi. Vui lòng thử lại.');
        }
    }

    private function hasProfile(User $user): bool
    {
        return $user->student()->exists() || $user->lecturer()->exists();
    }

    private function revokeSessions(User $user, Request $request): void
    {
        $user->setRememberToken(null);
        $user->save();

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }
    }

    private function data(User $user, User $actor): array
    {
        $user->loadMissing(['student', 'lecturer']);
        $unit = $user->lecturer?->department;
        if ($user->student) {
            $unit = $user->student->classname.' · '.$user->student->major;
        }

        return [
            'id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'unit' => $user->unit,
            'display_unit' => $user->unit ?? $unit,
            'is_self' => $user->is($actor),
        ];
    }
}
