<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCourseRequest;
use App\Models\AdminActivity;
use App\Models\Course;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(SaveCourseRequest::STATUSES)],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $query = Course::with('prerequisites');
        if (filled($filters['q'] ?? null)) {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn ($search) => $search->whereLike('course_code', $keyword)->orWhereLike('course_name', $keyword));
        }
        if (filled($filters['status'] ?? null)) {
            $query->where('status', $filters['status']);
        }

        $courses = $query->orderByDesc('id')->paginate(10);

        return response()->json([
            'data' => $courses->getCollection()->map(fn (Course $course) => $this->data($course)),
            'meta' => [
                'total' => $courses->total(),
                'system_total' => Course::count(),
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
            ],
        ]);
    }

    public function show(Course $course): JsonResponse
    {
        return response()->json(['data' => $this->data($course)]);
    }

    public function store(SaveCourseRequest $request): JsonResponse
    {
        $course = $this->write($request, null, fn () => $this->save(new Course, $request->validated()));

        return response()->json(['data' => $this->data($course), 'message' => 'Đã thêm môn học.'], 201);
    }

    public function update(SaveCourseRequest $request, Course $course): JsonResponse
    {
        $course = $this->write($request, $course, fn (Course $target) => $this->save($target, $request->validated()));

        return response()->json(['data' => $this->data($course), 'message' => 'Đã cập nhật môn học.']);
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        $this->write($request, $course, function (Course $target) {
            if ($target->sections()->exists() || $target->prerequisites()->exists()
                || DB::table('course_prerequisites')->where('prerequisite_course_id', $target->id)->exists()) {
                throw ValidationException::withMessages([
                    'course' => 'Môn học đang được dùng trong lớp học phần hoặc quan hệ tiên quyết. Hãy chuyển trạng thái sang Ngừng sử dụng.',
                ]);
            }
            $target->delete();

            return $target;
        });

        return response()->json(['message' => 'Đã xóa môn học.']);
    }

    private function save(Course $course, array $values): Course
    {
        $duplicates = Course::whereRaw('UPPER(course_code) = ?', [$values['course_code']]);
        if ($course->exists) {
            $duplicates->whereKeyNot($course->id);
        }
        if ($duplicates->exists()) {
            throw ValidationException::withMessages(['course_code' => 'Mã môn học đã được sử dụng.']);
        }

        if (array_key_exists('course_type', $values) || ! $course->exists) {
            $values['course_type'] = $values['course_type'] ?? 'Học phần chuyên ngành';
        }
        if ($course->exists && (int) $values['credits'] !== (int) $course->credits
            && $course->sections()->where(fn ($q) => $q->has('enrollments')->orHas('grades'))->exists()) {
            throw ValidationException::withMessages(['credits' => 'Môn đã có đăng ký hoặc điểm. Hãy tạo mã môn mới khi đổi số tín chỉ.']);
        }

        if (empty($values['department'])) {
            unset($values['department']);
        }
        $course->fill(collect($values)->except('prerequisites')->all())->save();
        if (array_key_exists('prerequisites', $values)) {
            $this->syncPrerequisites($course, $values['prerequisites']);
        }

        return $course;
    }

    private function syncPrerequisites(Course $course, ?string $input): void
    {
        $codes = collect(explode(',', strtoupper((string) $input)))->map(fn ($code) => trim($code))->filter()->unique();
        $ids = Course::whereIn('course_code', $codes)->pluck('id');
        if ($ids->count() !== $codes->count()) {
            throw ValidationException::withMessages(['prerequisites' => 'Có mã môn tiên quyết không tồn tại.']);
        }

        // Kiểm tra cả các môn tiên quyết gián tiếp trước khi lưu.
        $next = $ids;
        $checked = collect();
        while ($next->isNotEmpty()) {
            if ($next->contains($course->id)) {
                throw ValidationException::withMessages(['prerequisites' => 'Các môn tiên quyết tạo thành vòng lặp.']);
            }
            $checked = $checked->merge($next);
            $next = DB::table('course_prerequisites')->whereIn('course_id', $next)
                ->pluck('prerequisite_course_id')->diff($checked)->unique();
        }
        $course->prerequisites()->sync($ids);
    }

    private function write(Request $request, ?Course $course, Closure $operation): Course
    {
        try {
            $result = DB::transaction(function () use ($request, $course, $operation) {
                $admin = User::lockForUpdate()->find($request->user()->id);
                abort_unless($admin?->isAdmin() && $admin->is_active, 403, 'Bạn không có quyền quản trị.');

                $result = $course
                    ? $operation(Course::lockForUpdate()->findOrFail($course->id))
                    : $operation();
                AdminActivity::record($admin, $request->route()->getName(), $result);

                return $result;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['course_code' => 'Mã môn học đã được sử dụng.']);
        } catch (QueryException $error) {
            Log::error('Lỗi CSDL khi ghi môn học', [
                'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'sqlstate' => $error->getCode(),
            ]);
            abort(500, 'Chưa thể lưu thay đổi môn học. Vui lòng thử lại.');
        }

        Log::info('Cập nhật môn học', [
            'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'course_id' => $result->id,
        ]);

        return $result;
    }

    private function data(Course $course): array
    {
        return [
            'id' => $course->id,
            'course_code' => $course->course_code,
            'course_name' => $course->course_name,
            'credits' => (int) $course->credits,
            'course_type' => $course->course_type,
            'department' => $course->department,
            'prerequisites' => $course->prerequisites->pluck('course_code')->implode(', '),
            'status' => $course->status,
        ];
    }
}
