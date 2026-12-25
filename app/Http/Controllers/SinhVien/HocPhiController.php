<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Services\HocPhiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PDOException;

class HocPhiController extends Controller
{
    public function index(Request $request, HocPhiService $fees): View
    {
        $student = $request->user()->student;
        abort_unless($student, 403, 'Tài khoản chưa có hồ sơ sinh viên.');
        $data = $fees->terms($request, $student);
        if ($data['enabled'] && $data['semester']) {
            $data += $fees->details($data['semester']->id, $student->id);
        }

        return view('sinhvien.hoc-phi', $data + compact('student'));
    }

    public function transfer(Request $request, int $invoice, HocPhiService $fees): RedirectResponse
    {
        $student = $request->user()->student;
        abort_unless($student, 403);
        abort_unless($fees::available(), 503);
        $values = $request->validate([
            'amount' => 'required|integer|min:1',
            'bank_reference' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9][a-zA-Z0-9._\/-]{2,99}$/D'],
        ], [
            'amount.*' => 'Nhập số tiền nguyên dương bằng đồng.',
            'bank_reference.*' => 'Mã giao dịch gồm 3–100 ký tự chữ, số, dấu chấm, gạch ngang, gạch dưới hoặc dấu gạch chéo.',
        ]);
        try {
            $fees->reportTransfer($invoice, $student->id, $values['amount'], strtoupper($values['bank_reference']));
        } catch (PDOException $error) {
            $this->writeFailed($error, 'transfer', 'Không thể gửi thông tin chuyển khoản.');
        }

        return back()->with('success', 'Đã gửi thông tin chuyển khoản. Số dư sẽ cập nhật sau khi nhà trường xác nhận.');
    }
}
