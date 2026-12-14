<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProfileRequest;
use App\Models\AdminActivity;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'loai' => ['nullable', Rule::in(['sinh-vien', 'giang-vien'])],
            'status' => ['nullable', Rule::in([...SaveProfileRequest::STUDENT_STATUSES, ...SaveProfileRequest::LECTURER_STATUSES])],
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $profiles = match ($filters['loai'] ?? null) {
            'sinh-vien' => $this->rows('sinh-vien'),
            'giang-vien' => $this->rows('giang-vien'),
            default => $this->rows('sinh-vien')->unionAll($this->rows('giang-vien')),
        };
        $query = DB::query()->fromSub($profiles, 'profiles');
        if (filled($filters['q'] ?? null)) {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($search) => $search->whereLike('code', $keyword)
                ->orWhereLike('name', $keyword)->orWhereLike('email', $keyword)
                ->orWhereLike('phone', $keyword)->orWhereLike('username', $keyword));
        }
        if (filled($filters['status'] ?? null)) {
            $status = $filters['status'];
            $query->whereIn('status', in_array($status, ['Đang học', 'Đang theo học'], true)
                ? ['Đang học', 'Đang theo học'] : [$status]);
        }
        $page = $query->orderBy('name')->orderBy('kind')->orderBy('id')->paginate(10);

        return response()->json([
            'data' => $page->getCollection()->map(fn (object $row) => $this->formatRow($row)),
            'meta' => [
                'total' => $page->total(),
                'system_total' => Student::count() + Lecturer::count(),
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
            ],
        ]);
    }

    public function accounts(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'loai' => ['required', Rule::in(['sinh-vien', 'giang-vien'])],
            'q' => ['nullable', 'string', 'max:100'],
        ], ['loai.required' => 'Hãy chọn loại hồ sơ.', 'loai.in' => 'Loại hồ sơ không hợp lệ.']);

        $accounts = User::where('role', $this->accountRole($filters['loai']))
            ->doesntHave('student')->doesntHave('lecturer');
        if (filled($filters['q'] ?? null)) {
            $keyword = '%'.$filters['q'].'%';
            $accounts->where(fn ($search) => $search->whereLike('username', $keyword)
                ->orWhereLike('name', $keyword)->orWhereLike('email', $keyword));
        }

        return response()->json([
            'data' => $accounts->orderBy('username')->limit(30)->get(['id', 'username', 'name', 'email', 'phone']),
        ]);
    }

    public function show(string $loai, int $id): JsonResponse
    {
        return response()->json(['data' => $this->detail($loai, $id)]);
    }

    public function store(SaveProfileRequest $request, string $loai): JsonResponse
    {
        $values = $request->validated();
        $profile = $this->write($request, $values['user_id'], function (User $account) use ($loai, $values) {
            if ($account->role !== $this->accountRole($loai)) {
                throw ValidationException::withMessages(['user_id' => 'Tài khoản không đúng vai trò của hồ sơ.']);
            }
            if ($account->student()->exists() || $account->lecturer()->exists()) {
                throw ValidationException::withMessages(['user_id' => 'Tài khoản đã có hồ sơ liên kết.']);
            }
            $profile = $loai === 'sinh-vien' ? new Student : new Lecturer;
            $profile->user()->associate($account);
            $this->save($profile, $account, $values);

            return $profile;
        });

        return response()->json([
            'data' => $this->detail($loai, $profile->id),
            'message' => 'Đã tạo hồ sơ.',
        ], 201);
    }

    public function update(SaveProfileRequest $request, string $loai, int $id): JsonResponse
    {
        $profile = $this->profile($loai, $id);
        $values = $request->validated();
        $this->write($request, $profile->user_id, function (User $account) use ($profile, $values) {
            $target = $profile->newQuery()->lockForUpdate()->findOrFail($profile->id);
            $this->save($target, $account, $values);

            return $target;
        });

        return response()->json(['data' => $this->detail($loai, $id), 'message' => 'Đã cập nhật hồ sơ.']);
    }

    public function destroy(Request $request, string $loai, int $id): JsonResponse
    {
        $profile = $this->profile($loai, $id);
        $this->write($request, $profile->user_id, function () use ($profile) {
            $target = $profile->newQuery()->lockForUpdate()->findOrFail($profile->id);

            $hasHistory = $target instanceof Student
                ? $target->enrollments()->exists() || $target->grades()->exists() || $target->attendanceRecords()->exists()
                : $target->sections()->exists()
                    || DB::table('grades')->where('entered_by_lecturer_id', $target->id)->exists()
                    || DB::table('attendance_records')->where('recorded_by_lecturer_id', $target->id)->exists();
            if ($hasHistory) {
                throw ValidationException::withMessages(['profile' => 'Hồ sơ có dữ liệu học vụ liên quan nên không thể xóa.']);
            }
            $target->delete();

            return $target;
        });

        return response()->json(['message' => 'Đã xóa hồ sơ. Tài khoản liên kết vẫn được giữ.']);
    }

    private function save(Student|Lecturer $profile, User $account, array $values): void
    {
        $codeColumn = $profile instanceof Student ? 'student_code' : 'lecturer_code';
        $duplicate = $profile->newQuery()->where($codeColumn, $values['code']);
        if ($profile->exists) {
            $duplicate->whereKeyNot($profile->id);
        }
        if ($duplicate->exists()) {
            throw ValidationException::withMessages(['code' => 'Mã hồ sơ đã được sử dụng.']);
        }
        if (User::where('email', $values['email'])->whereKeyNot($account->id)->exists()) {
            throw ValidationException::withMessages(['email' => 'Email đã thuộc về tài khoản khác.']);
        }

        $profile->fill([
            $codeColumn => $values['code'],
            'fullname' => $values['name'],
            'status' => $values['status'] === 'Đang học' ? 'Đang theo học' : $values['status'],
            ...($profile instanceof Student ? [
                'classname' => $values['class_name'],
                'major' => $values['major'],
                'academic_year' => $values['cohort'],
            ] : [
                'department' => $values['department'],
                'specialization' => $values['division'],
                'position' => $values['position'],
            ]),
        ]);
        $profile->save();

        $account->fill(['name' => $values['name'], 'email' => $values['email'], 'phone' => $values['phone'] ?? null]);
        if ($account->isDirty('email')) {
            $account->email_verified_at = null;
        }
        $account->save();
    }

    private function write(Request $request, int $accountId, Closure $operation): Student|Lecturer
    {
        try {
            $profile = DB::transaction(function () use ($request, $accountId, $operation) {
                $accounts = User::whereKey([$request->user()->id, $accountId])
                    ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $admin = $accounts->get($request->user()->id);
                abort_unless($admin?->isAdmin() && $admin->is_active, 403, 'Bạn không có quyền quản trị.');

                $account = $accounts->get($accountId);
                if (! $account) {
                    throw ValidationException::withMessages(['user_id' => 'Không tìm thấy tài khoản liên kết.']);
                }

                $result = $operation($account);
                AdminActivity::record($admin, $request->route()->getName(), $result);

                return $result;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['profile' => 'Mã hồ sơ, email hoặc liên kết tài khoản đã được sử dụng.']);
        } catch (QueryException $error) {
            Log::error('Lỗi CSDL khi ghi hồ sơ', [
                'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'sqlstate' => $error->getCode(),
            ]);
            abort(500, 'Chưa thể lưu thay đổi hồ sơ. Vui lòng thử lại.');
        }

        Log::info('Cập nhật quản trị hồ sơ', [
            'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'profile_id' => $profile->id,
        ]);

        return $profile;
    }

    private function accountRole(string $kind): string
    {
        return $kind === 'sinh-vien' ? 'sinh_vien' : 'giang_vien';
    }

    private function profile(string $kind, int $id): Student|Lecturer
    {
        return $kind === 'sinh-vien' ? Student::findOrFail($id) : Lecturer::findOrFail($id);
    }

    private function rows(string $kind): Builder
    {
        $student = $kind === 'sinh-vien';
        $table = $student ? 'students' : 'lecturers';
        $fields = $student
            ? 'student_code as code, classname as class_name, major, academic_year as cohort, NULL as department, NULL as division, NULL as position'
            : 'lecturer_code as code, NULL as class_name, NULL as major, NULL as cohort, department, specialization as division, position';

        return DB::table($table)->join('users', 'users.id', '=', "{$table}.user_id")
            ->select("{$table}.id", "{$table}.user_id", "{$table}.fullname as name", "{$table}.status", 'users.email', 'users.phone', 'users.username')
            ->selectRaw($fields)
            ->selectRaw('? as kind', [$kind]);
    }

    private function detail(string $kind, int $id): array
    {
        $table = $kind === 'sinh-vien' ? 'students' : 'lecturers';
        $row = $this->rows($kind)->where("{$table}.id", $id)->first();
        abort_if($row === null, 404, 'Không tìm thấy hồ sơ.');

        return $this->formatRow($row);
    }

    private function formatRow(object $row): array
    {
        $student = $row->kind === 'sinh-vien';

        return array_replace((array) $row, [
            'status' => $row->status === 'Đang theo học' ? 'Đang học' : $row->status,
            'role' => $student ? 'Sinh viên' : 'Giảng viên',
            'unit' => $student ? "{$row->class_name} · {$row->major}" : $row->department,
        ]);
    }
}
