<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HoSoController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị hồ sơ cá nhân giảng viên từ MySQL
     */
    public function index(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);
        $user = $lecturer->user;

        $profile = [
            'name' => $lecturer->fullname,
            'code' => $lecturer->lecturer_code,
            'initials' => $header['userInitials'],
            'gender' => $lecturer->gender ?: 'Chưa cập nhật',
            'dob' => $lecturer->dob ? Carbon::parse($lecturer->dob)->format('d/m/Y') : 'Chưa cập nhật',
            'pob' => $lecturer->pob ?: 'Chưa cập nhật',
            'department' => $lecturer->department ?: 'Chưa cập nhật',
            'specialization' => $lecturer->specialization ?: 'Chưa cập nhật',
            'academic_title' => $lecturer->academic_title ?: 'Chưa cập nhật',
            'position' => $lecturer->position ?: 'Giảng viên',
            'start_working_date' => $lecturer->start_working_date ? Carbon::parse($lecturer->start_working_date)->format('d/m/Y') : 'Chưa cập nhật',
            'status' => $lecturer->status ?: 'Đang công tác',
            'email' => $user?->email ?? 'Chưa cập nhật',
            'phone' => $user?->phone ?? 'Chưa cập nhật',
            'office' => $lecturer->office ?: 'Chưa cập nhật',
            'username' => $user?->username ?? $lecturer->lecturer_code,
            'role' => 'Giảng viên',
            'account_status' => ($user && $user->is_active) ? 'Đang hoạt động' : 'Tạm khóa',
        ];

        return view('giangvien.ho-so', array_merge($header, compact('profile')));
    }

    /**
     * Cập nhật thông tin liên hệ giảng viên trực tiếp vào MySQL
     */
    public function updateContact(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $user = $lecturer->user;

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'phone' => User::phoneRules(true),
            'office' => 'required|string|max:100',
        ], [
            'email.required' => 'Vui lòng nhập email công tác.',
            'email.max' => 'Email công tác tối đa 255 ký tự.',
            'phone.max' => 'Số điện thoại tối đa 20 ký tự.',
            'office.max' => 'Phòng làm việc tối đa 100 ký tự.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'phone.regex' => 'Số điện thoại không đúng định dạng.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'office.required' => 'Vui lòng nhập phòng làm việc.',
        ]);

        DB::transaction(function () use ($lecturer, $user, $validated) {
            $lecturer->update(['office' => $validated['office']]);
            $user->fill(['email' => $validated['email'], 'phone' => $validated['phone']]);
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
            $user->save();
        });

        return redirect()->route('giangvien.hoso')
            ->with('success', 'Thông tin liên hệ đã được cập nhật vào cơ sở dữ liệu!');
    }
}
