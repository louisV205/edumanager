<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveRegistrationPeriodRequest;
use App\Models\AdminActivity;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrationPeriodController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'semester_id' => ['nullable', 'integer', Rule::exists('semesters', 'id')],
            'status' => ['nullable', Rule::in(RegistrationPeriod::STATUSES)],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $query = RegistrationPeriod::with('semester');
        if (filled($filters['q'] ?? null)) {
            $text = $filters['q'];
            $query->where(function ($search) use ($text) {
                $search->whereLike('period_name', '%'.$text.'%');
                if (preg_match('/^DK-(\d{1,18})$/i', $text, $matches)) {
                    $search->orWhere('id', (int) $matches[1]);
                }
            });
        }
        if (filled($filters['semester_id'] ?? null)) {
            $query->where('semester_id', $filters['semester_id']);
        }
        if (filled($filters['status'] ?? null)) {
            $status = $filters['status'];
            $query->whereIn('status', $status === RegistrationPeriod::OPEN ? [RegistrationPeriod::OPEN, 'ĐANG MỞ'] : [$status]);
        }

        $periods = $query->orderByDesc('start_date')->orderByDesc('id')->paginate(10);
        $gateOpen = RegistrationPeriod::gateIsOpen();

        return response()->json([
            'data' => $periods->getCollection()->map(fn (RegistrationPeriod $period) => $this->data($period, $gateOpen)),
            'meta' => [
                'total' => $periods->total(),
                'system_total' => RegistrationPeriod::count(),
                'current_page' => $periods->currentPage(),
                'last_page' => $periods->lastPage(),
                'gate_open' => $gateOpen,
            ],
        ]);
    }

    public function show(RegistrationPeriod $period): JsonResponse
    {
        return response()->json(['data' => $this->data($period, RegistrationPeriod::gateIsOpen())]);
    }

    public function store(SaveRegistrationPeriodRequest $request): JsonResponse
    {
        $period = $this->write($request, null, function () use ($request) {
            $this->checkOverlap($request->validated());

            return RegistrationPeriod::create($request->validated());
        });

        return response()->json(['data' => $this->data($period, RegistrationPeriod::gateIsOpen()), 'message' => 'Đã tạo đợt đăng ký.'], 201);
    }

    public function update(SaveRegistrationPeriodRequest $request, RegistrationPeriod $period): JsonResponse
    {
        $period = $this->write($request, $period, function (RegistrationPeriod $target) use ($request) {
            $values = $request->validated();
            if ((int) $values['semester_id'] !== (int) $target->semester_id && $target->enrollments()->exists()) {
                throw ValidationException::withMessages(['semester_id' => 'Đợt đã có lượt đăng ký nên không thể chuyển sang học kỳ khác.']);
            }
            $this->checkOverlap($values, $target);
            $target->update($values);

            return $target;
        });

        return response()->json(['data' => $this->data($period, RegistrationPeriod::gateIsOpen()), 'message' => 'Đã cập nhật đợt đăng ký.']);
    }

    private function checkOverlap(array $data, ?RegistrationPeriod $current = null): void
    {
        if ($data['status'] !== RegistrationPeriod::OPEN) {
            return;
        }

        $semester = Semester::whereKey($data['semester_id'])->lockForUpdate()->firstOrFail();
        if ($semester->status === 'Đã kết thúc') {
            throw ValidationException::withMessages(['semester_id' => 'Không thể mở đăng ký cho học kỳ đã kết thúc.']);
        }

        $overlap = RegistrationPeriod::where('semester_id', $data['semester_id'])
            ->when($current, fn ($query) => $query->whereKeyNot($current->id))
            ->whereIn('status', [RegistrationPeriod::OPEN, 'ĐANG MỞ'])
            ->where('start_date', '<', str_replace('T', ' ', $data['end_date']).':00')
            ->where('end_date', '>', str_replace('T', ' ', $data['start_date']).':00')
            ->lockForUpdate()->first();

        if ($overlap) {
            throw ValidationException::withMessages(['start_date' => 'Trùng thời gian với đợt đang mở: '.$overlap->period_name]);
        }
    }

    public function destroy(Request $request, RegistrationPeriod $period): JsonResponse
    {
        $this->write($request, $period, function (RegistrationPeriod $target) {
            if ($target->enrollments()->exists()) {
                throw ValidationException::withMessages([
                    'period' => 'Đợt đã có lượt đăng ký. Hãy chuyển trạng thái sang Đã đóng để giữ lịch sử.',
                ]);
            }
            $target->delete();

            return $target;
        });

        return response()->json(['message' => 'Đã xóa đợt đăng ký.']);
    }

    public function gate(Request $request): JsonResponse
    {
        $request->validate(['is_open' => ['required', 'boolean']], [
            'is_open.required' => 'Vui lòng chọn trạng thái cổng.',
            'is_open.boolean' => 'Trạng thái cổng không hợp lệ.',
        ]);
        $open = $request->boolean('is_open');

        $this->write($request, null, function () use ($open) {
            DB::table('registration_gate')->upsert([['id' => 1, 'is_open' => $open]], ['id'], ['is_open']);
        });

        return response()->json([
            'data' => ['is_open' => $open],
            'message' => $open ? 'Đã mở cổng đăng ký.' : 'Đã đóng cổng đăng ký.',
        ]);
    }

    private function write(Request $request, ?RegistrationPeriod $period, Closure $operation): ?RegistrationPeriod
    {
        try {
            $result = DB::transaction(function () use ($request, $period, $operation) {
                $admin = User::lockForUpdate()->find($request->user()->id);
                abort_unless($admin?->isAdmin() && $admin->is_active, 403, 'Bạn không có quyền quản trị.');

                $result = $period
                    ? $operation(RegistrationPeriod::lockForUpdate()->findOrFail($period->id))
                    : $operation();
                $event = $request->route()->getName();
                if ($event === 'admin.periods.gate') {
                    $event = $request->boolean('is_open') ? 'admin.periods.open' : 'admin.periods.close';
                }
                AdminActivity::record($admin, $event, $result);

                return $result;
            }, 3);
        } catch (QueryException $error) {
            Log::error('Lỗi CSDL khi ghi đợt đăng ký', [
                'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'sqlstate' => $error->getCode(),
            ]);
            abort(500, 'Chưa thể lưu cấu hình đăng ký. Vui lòng thử lại.');
        }

        Log::info('Cập nhật cấu hình đăng ký', [
            'route' => $request->route()->getName(), 'admin_id' => $request->user()->id, 'period_id' => $result?->id,
        ]);

        return $result;
    }

    private function data(RegistrationPeriod $period, bool $gateOpen): array
    {
        return [
            'id' => $period->id,
            'code' => sprintf('DK-%04d', $period->id),
            'period_name' => $period->period_name,
            'semester_id' => $period->semester_id,
            'semester' => $period->semester->semester_name.' · '.$period->semester->academic_year,
            'start_date' => $period->start_date->format('Y-m-d\TH:i'),
            'end_date' => $period->end_date->format('Y-m-d\TH:i'),
            'status' => $period->status === 'ĐANG MỞ' ? RegistrationPeriod::OPEN : $period->status,
            'availability' => $period->availability($gateOpen),
            'min_credits' => $period->min_credits,
            'max_credits' => $period->max_credits,
            'accepting_registrations' => $period->isOpen($gateOpen),
        ];
    }
}
