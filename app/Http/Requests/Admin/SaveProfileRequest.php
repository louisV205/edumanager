<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveProfileRequest extends FormRequest
{
    public const STUDENT_STATUSES = ['Đang học', 'Đang theo học', 'Bảo lưu', 'Đã tốt nghiệp'];

    public const LECTURER_STATUSES = ['Đang công tác', 'Nghỉ phép', 'Ngừng công tác'];

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        $student = $this->route('loai') === 'sinh-vien';

        return [
            'user_id' => $this->isMethod('POST') ? ['required', 'integer', 'min:1'] : ['prohibited'],
            'code' => ['required', 'alpha_dash:ascii', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in($student ? self::STUDENT_STATUSES : self::LECTURER_STATUSES)],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s().-]+$/'],
            ...($student ? [
                'class_name' => ['required', 'string', 'max:255'],
                'major' => ['required', 'string', 'max:255'],
                'cohort' => ['required', 'string', 'max:255'],
            ] : [
                'department' => ['required', 'string', 'max:255'],
                'division' => ['required', 'string', 'max:255'],
                'position' => ['required', 'string', 'max:255'],
            ]),
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Vui lòng chọn tài khoản liên kết.',
            'user_id.integer' => 'Tài khoản liên kết không hợp lệ.',
            'user_id.prohibited' => 'Không thể đổi tài khoản liên kết của hồ sơ đã tạo.',
            '*.required' => 'Vui lòng nhập :attribute.',
            '*.string' => ':attribute phải là văn bản.',
            '*.max' => ':attribute vượt quá độ dài cho phép.',
            'code.alpha_dash' => 'Mã hồ sơ chỉ dùng chữ không dấu, số, gạch ngang hoặc gạch dưới.',
            'status.in' => 'Trạng thái không phù hợp với loại hồ sơ.',
            'email.email' => 'Email không hợp lệ.',
            'phone.regex' => 'Số điện thoại không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'mã hồ sơ', 'name' => 'họ và tên', 'email' => 'email', 'phone' => 'số điện thoại',
            'status' => 'trạng thái', 'class_name' => 'lớp', 'major' => 'ngành', 'cohort' => 'khóa',
            'department' => 'khoa / đơn vị', 'division' => 'bộ môn', 'position' => 'chức danh',
        ];
    }
}
