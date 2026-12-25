<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\HocPhiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PDOException;

class HocPhiController extends Controller
{
    public function index(Request $request, HocPhiService $fees): View
    {
        $data = $fees->terms($request) + ['catalog' => 'hoc-phi'];
        $semester = $data['semester'];
        if (! $data['enabled'] || ! $semester) {
            return view('admin.hoc-phi', $data);
        }
        $termId = $semester->id;
        $year = HocPhiService::year($semester->academic_year);
        $rates = DB::table('tuition_rates')->orderByDesc('academic_year')->get();
        $rate = $rates->firstWhere('academic_year', $year)?->price_per_credit;
        $deadline = $fees->registrationDeadline($termId);
        if ($studentId = $request->integer('student_id')) {
            $detail = $fees->details($termId, $studentId);
            abort_unless($detail['bill'], 404);

            return view('admin.hoc-phi', $data + $detail + compact('deadline'));
        }

        $ledger = DB::query()->fromSub($fees->ledger($termId), 'ledger');
        $totals = (clone $ledger)->selectRaw('COUNT(*) AS students, COUNT(invoice_id) AS finalized,
            SUM(IF(invoice_id IS NULL,total_amount,0)) AS estimates, SUM(paid_amount) AS paid,
            SUM(balance) AS debt, COUNT(pending_amount) AS pending, SUM(total_amount IS NULL) AS unpriced')->first();
        $keyword = $request->string('q')->trim()->limit(100, '')->toString();
        $status = $request->string('status')->toString();
        if ($keyword !== '') {
            $ledger->where(fn ($q) => $q->where('fullname', 'like', "%{$keyword}%")
                ->orWhere('student_code', 'like', "%{$keyword}%")->orWhere('invoice_code', 'like', "%{$keyword}%"));
        }
        if ($status === 'pending') {
            $ledger->whereNotNull('pending_amount');
        } elseif (isset(HocPhiService::STATES[$status])) {
            $ledger->where('state', $status);
        }
        $rows = $ledger->orderByRaw('pending_amount IS NOT NULL DESC')->orderBy('student_code')->paginate(12)->withQueryString();

        return view('admin.hoc-phi', $data + compact('year', 'rate', 'rates', 'deadline', 'totals', 'keyword', 'status', 'rows'));
    }

    public function review(Request $request, int $payment, HocPhiService $fees): RedirectResponse
    {
        abort_unless($fees::available(), 503);
        $values = $request->validate([
            'invoice_id' => 'required|integer', 'decision' => 'required|in:accept,reject',
            'review_note' => 'nullable|required_if:decision,reject|string|max:255',
            'verified' => 'required_if:decision,accept|accepted_if:decision,accept',
        ], [
            'review_note.required_if' => 'Hãy cho sinh viên biết lý do từ chối.',
            'review_note.max' => 'Ghi chú tối đa 255 ký tự.',
            'verified.*' => 'Cần đối chiếu mã giao dịch và số tiền với sao kê trước khi xác nhận.',
        ]);
        $accept = $values['decision'] === 'accept';
        try {
            $fees->review($payment, $values['invoice_id'], $request->user()->id, $accept, $values['review_note'] ?? null);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'review', 'Không thể lưu kết quả đối soát.');
        }

        return back()->with('success', $accept ? 'Đã ghi nhận khoản thu và cập nhật công nợ.' : 'Đã từ chối giao dịch và lưu lý do.');
    }

    public function rate(Request $request): RedirectResponse
    {
        abort_unless(HocPhiService::available(), 503);
        $values = $request->validate([
            'academic_year' => ['required', 'string', 'regex:/^\d{4}-\d{4}$/D'],
            'price_per_credit' => 'required|integer|min:1|max:999999999',
        ], ['academic_year.regex' => 'Nhập năm học theo mẫu 2026-2027.',
            'price_per_credit.*' => 'Đơn giá phải là số nguyên từ 1 đến 999.999.999 đồng.']);
        $year = $values['academic_year'];
        if ((int) substr($year, 5) !== (int) substr($year, 0, 4) + 1) {
            throw ValidationException::withMessages(['academic_year' => 'Hai năm phải liên tiếp nhau.']);
        }
        try {
            DB::statement('CALL edu_set_rate(?, ?, ?)', [$year, $values['price_per_credit'], $request->user()->id]);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'price_per_credit', 'Không thể lưu đơn giá học phí.');
        }

        return back()->with('success', "Đã lưu đơn giá năm học {$year}. Các phiếu đã chốt giữ nguyên số tiền.");
    }

    public function finalize(Request $request, HocPhiService $fees): RedirectResponse
    {
        abort_unless(HocPhiService::available(), 503);
        $values = $request->validate([
            'student_id' => 'required|integer', 'semester_id' => 'required|integer',
            'preview' => 'required|string|size:64', 'discount_amount' => 'required|integer|min:0',
            'due_date' => 'required|date_format:Y-m-d|after_or_equal:'.now('Asia/Ho_Chi_Minh')->toDateString(),
        ], ['due_date.*' => 'Hạn nộp phải từ hôm nay trở đi.', 'discount_amount.*' => 'Nhập số tiền miễn giảm hợp lệ.']);
        try {
            $fees->finalize($values['student_id'], $values['semester_id'], $request->user()->id,
                $values['due_date'], $values['discount_amount'], $values['preview']);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'invoice', 'Không thể chốt phiếu học phí.');
        }

        return redirect()->route('admin.hocphi', $request->only('semester_id', 'student_id'))
            ->with('success', 'Đã chốt học phí. Sinh viên có thể xem phiếu trên trang học phí.');
    }
}
