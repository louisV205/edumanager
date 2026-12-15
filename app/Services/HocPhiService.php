<?php

namespace App\Services;

use App\Models\Semester;
use App\Models\Student;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class HocPhiService
{
    public const STATES = [
        'estimate' => 'Tạm tính', 'unpriced' => 'Chưa có giá',
        'unpaid' => 'Chưa đóng', 'partial' => 'Đóng một phần',
        'overdue' => 'Quá hạn', 'paid' => 'Đã hoàn tất',
    ];

    public static function available(): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        $request = app()->bound('request') ? app('request') : null;
        $key = 'hocphi.available.'.DB::getDefaultConnection();

        if ($request && $request->attributes->has($key)) {
            return (bool) $request->attributes->get($key);
        }

        $available = Schema::hasColumn('payments', 'reviewed_by');
        $request?->attributes->set($key, $available);

        return $available;
    }

    public static function year(string $year): string
    {
        return str_replace(['–', '—', ' '], ['-', '-', ''], $year);
    }

    public static function money(int|string|null $amount): string
    {
        return $amount === null ? '—' : number_format((int) $amount, 0, ',', '.').' đ';
    }

    public function terms(Request $request, ?Student $student = null): array
    {
        $enabled = self::available();
        $semesters = Semester::query()
            ->when($student && $enabled, function ($query) use ($student) {
                $query->where('is_active', true)
                    ->orWhereIn('id', DB::table('v_tuition_estimates')->select('semester_id')->where('student_id', $student->id))
                    ->orWhereIn('id', DB::table('tuition_invoices')->select('semester_id')->where('student_id', $student->id));
            })
            ->orderByDesc('start_date')->get();
        $semester = $semesters->firstWhere('id', $request->integer('semester_id'))
            ?? $semesters->firstWhere('is_active', true) ?? $semesters->first();

        return compact('enabled', 'semesters', 'semester');
    }

    public function ledger(int $termId): Builder
    {
        $estimates = DB::table('v_tuition_estimates')->where('semester_id', $termId)
            ->selectRaw('student_id, SUM(amount) AS estimated')->groupBy('student_id');
        $bills = DB::table('v_tuition_balances')->where('semester_id', $termId);
        $pending = DB::table('payments')->where('status', 'pending')
            ->selectRaw('invoice_id, SUM(amount) AS pending_amount')->groupBy('invoice_id');

        return DB::table('students as s')
            ->leftJoinSub($estimates, 'e', 's.id', '=', 'e.student_id')
            ->leftJoinSub($bills, 'b', 's.id', '=', 'b.student_id')
            ->leftJoinSub($pending, 'p', 'b.invoice_id', '=', 'p.invoice_id')
            ->where(fn ($q) => $q->whereNotNull('e.student_id')->orWhereNotNull('b.invoice_id'))
            ->select(['s.id as student_id', 's.fullname', 's.student_code', 's.classname', 'b.invoice_id',
                'b.invoice_code', 'b.due_date', 'b.discount_amount', 'b.paid_amount', 'b.balance', 'p.pending_amount'])
            ->selectRaw('COALESCE(b.total_amount,e.estimated) AS total_amount')
            ->selectRaw("COALESCE(b.payment_status, IF(e.estimated IS NULL,'unpriced','estimate')) AS state");
    }

    public function details(int $termId, int $studentId): array
    {
        $bill = $this->ledger($termId)->where('s.id', $studentId)->first();
        $lines = $payments = collect();
        if ($bill?->invoice_id) {
            $lines = DB::table('tuition_details')->where('invoice_id', $bill->invoice_id)->orderBy('section_code')->get();
            $payments = DB::table('payments as p')->leftJoin('users as u', 'u.id', '=', 'p.reviewed_by')
                ->where('p.invoice_id', $bill->invoice_id)->orderByDesc('p.id')->get(['p.*', 'u.name as reviewer']);
        } elseif ($bill) {
            $lines = $this->estimates($termId, $studentId);
        }

        return compact('bill', 'lines', 'payments');
    }

    private function estimates(int $termId, int $studentId): Collection
    {
        return DB::table('v_tuition_estimates')->where('semester_id', $termId)
            ->where('student_id', $studentId)->orderBy('section_code')->orderBy('enrollment_id')->get();
    }

    public function registrationDeadline(int $termId): ?CarbonImmutable
    {
        $end = DB::table('registration_periods')->where('semester_id', $termId)
            ->where('status', '<>', 'Đã đóng')->where('end_date', '>=', now('Asia/Ho_Chi_Minh'))->max('end_date');

        return $end ? CarbonImmutable::parse($end, 'Asia/Ho_Chi_Minh') : null;
    }

    public function finalize(int $studentId, int $termId, int $adminId, string $dueDate, int $discount, string $preview): void
    {
        // edu_finalize_tuition tự COMMIT. Giữ khóa đến khi kiểm tra xong bản xem trước và lưu toàn bộ chi tiết.
        DB::transaction(function () use ($studentId, $termId, $adminId, $dueDate, $discount, $preview) {
            Student::whereKey($studentId)->lockForUpdate()->firstOrFail();
            $semester = Semester::whereKey($termId)->sharedLock()->firstOrFail();
            if (DB::table('tuition_invoices')->where('semester_id', $termId)->where('student_id', $studentId)->exists()) {
                throw ValidationException::withMessages(['invoice' => 'Học phí của sinh viên trong học kỳ này đã được chốt.']);
            }
            if ($this->registrationDeadline($termId)) {
                throw ValidationException::withMessages(['semester_id' => 'Cần kết thúc các đợt đăng ký trước khi chốt học phí.']);
            }
            $rate = DB::table('tuition_rates')->where('academic_year', self::year($semester->academic_year))->sharedLock()->first();
            $lines = $this->estimates($termId, $studentId);
            if (! $rate || $lines->isEmpty() || $lines->contains(fn ($line) => $line->price_per_credit != $rate->price_per_credit)
                || ! hash_equals(self::preview($lines), $preview)) {
                throw ValidationException::withMessages(['invoice' => 'Đơn giá hoặc học phần đã thay đổi. Hãy xem lại bảng tính trước khi chốt.']);
            }
            if ($discount > $lines->sum('amount')) {
                throw ValidationException::withMessages(['discount_amount' => 'Miễn giảm không được vượt quá học phí.']);
            }
            $invoiceId = DB::table('tuition_invoices')->insertGetId([
                'student_id' => $studentId, 'semester_id' => $termId, 'invoice_code' => "HP-{$termId}-{$studentId}",
                'due_date' => $dueDate, 'discount_amount' => $discount, 'finalized_by' => $adminId,
                'finalized_at' => now('Asia/Ho_Chi_Minh'),
            ]);
            DB::table('tuition_details')->insert($lines->map(fn ($line) => [
                'invoice_id' => $invoiceId, 'enrollment_id' => $line->enrollment_id,
                'course_name' => $line->course_name, 'section_code' => $line->section_code,
                'credits' => $line->credits, 'study_type' => $line->study_type, 'price_per_credit' => $line->price_per_credit,
            ])->all());
        }, 3);
    }

    public function reportTransfer(int $invoiceId, int $studentId, int $amount, string $reference): void
    {
        DB::transaction(function () use ($invoiceId, $studentId, $amount, $reference) {
            DB::table('tuition_invoices')->where('id', $invoiceId)->where('student_id', $studentId)
                ->lockForUpdate()->firstOrFail();
            if (DB::table('payments')->where('invoice_id', $invoiceId)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['transfer' => 'Phiếu đang có giao dịch chờ xác nhận. Vui lòng đợi kết quả đối soát.']);
            }
            $this->checkTransfer($invoiceId, $amount, $reference);
            DB::table('payments')->insert([
                'invoice_id' => $invoiceId, 'transaction_code' => 'CK-'.strtoupper(bin2hex(random_bytes(8))),
                'payment_method' => 'bank_transfer', 'amount' => $amount, 'bank_reference' => $reference,
                'status' => 'pending', 'created_at' => now('Asia/Ho_Chi_Minh'),
            ]);
        }, 3);
    }

    private function checkTransfer(int $invoiceId, int $amount, string $reference): void
    {
        $balance = DB::table('v_tuition_balances')->where('invoice_id', $invoiceId)->value('balance');
        if ($amount < 1 || $amount > (int) $balance) {
            throw ValidationException::withMessages(['amount' => 'Số tiền phải lớn hơn 0 và không vượt quá số dư của phiếu.']);
        }
        if (DB::table('payments')->where('payment_method', 'bank_transfer')->where('gateway_transaction_id', $reference)->exists()) {
            throw ValidationException::withMessages(['bank_reference' => 'Mã giao dịch này đã được ghi nhận. Hãy kiểm tra lại sao kê.']);
        }
    }

    public function review(int $paymentId, int $invoiceId, int $adminId, bool $accept, ?string $note): void
    {
        try {
            DB::transaction(function () use ($paymentId, $invoiceId, $adminId, $accept, $note) {
                DB::table('tuition_invoices')->where('id', $invoiceId)->lockForUpdate()->firstOrFail();
                $payment = DB::table('payments')->where('id', $paymentId)->where('invoice_id', $invoiceId)
                    ->where('payment_method', 'bank_transfer')->whereNotNull('bank_reference')->lockForUpdate()->firstOrFail();
                if ($payment->status !== 'pending') {
                    throw ValidationException::withMessages(['review' => 'Giao dịch đã được xử lý.']);
                }
                if ($accept) {
                    $this->checkTransfer($invoiceId, $payment->amount, $payment->bank_reference);
                }
                // Chỉ giữ mã ngân hàng duy nhất khi đã đối soát để có thể gửi lại sau khi bị từ chối.
                $time = now('Asia/Ho_Chi_Minh');
                DB::table('payments')->where('id', $paymentId)->update([
                    'status' => $accept ? 'success' : 'failed', 'paid_at' => $accept ? $time : null,
                    'gateway_transaction_id' => $accept ? $payment->bank_reference : null,
                    'reviewed_by' => $adminId, 'reviewed_at' => $time, 'review_note' => $note,
                ]);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['review' => 'Giao dịch này đã được ghi nhận trên phiếu khác.']);
        }
    }

    public static function preview(Collection $lines): string
    {
        return hash('sha256', $lines->toJson());
    }
}
