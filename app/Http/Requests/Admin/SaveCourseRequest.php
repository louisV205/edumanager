<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCourseRequest extends FormRequest
{
    public const STATUSES = ['Đang sử dụng', 'Ngừng sử dụng'];

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('course_code'))) {
            $this->merge(['course_code' => strtoupper(trim($this->input('course_code')))]);
        }
    }

    public function rules(): array
    {
        return [
            'course_code' => ['required', 'alpha_dash:ascii', 'max:100'],
            'course_name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'between:1,30'],
            'department' => ['nullable', 'string', 'max:255'],
            'prerequisites' => ['nullable', 'string', 'max:2000'],
            'course_type' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Vui lòng nhập :attribute.',
            '*.string' => ':attribute phải là văn bản.',
            '*.max' => ':attribute vượt quá độ dài cho phép.',
            'course_code.alpha_dash' => 'Mã môn chỉ dùng chữ không dấu, số, dấu gạch ngang hoặc gạch dưới.',
            'credits.integer' => 'Số tín chỉ phải là số nguyên.',
            'credits.between' => 'Số tín chỉ phải từ 1 đến 30.',
            'status.in' => 'Trạng thái môn học không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return ['course_code' => 'mã môn', 'course_name' => 'tên môn học', 'credits' => 'số tín chỉ',
            'department' => 'khoa phụ trách', 'prerequisites' => 'mã môn tiên quyết', 'course_type' => 'nhóm học phần', 'status' => 'trạng thái'];
    }
}
