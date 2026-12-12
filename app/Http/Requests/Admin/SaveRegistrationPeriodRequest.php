<?php

namespace App\Http\Requests\Admin;

use App\Models\RegistrationPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveRegistrationPeriodRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $period = $this->route('period');

        $this->mergeIfMissing([
            'min_credits' => $period?->min_credits ?? RegistrationPeriod::DEFAULT_MIN_CREDITS,
            'max_credits' => $period?->max_credits ?? RegistrationPeriod::DEFAULT_MAX_CREDITS,
        ]);
    }

    public function rules(): array
    {
        return [
            'period_name' => ['required', 'string', 'max:255'],
            'semester_id' => ['required', 'integer', Rule::exists('semesters', 'id')],
            'start_date' => ['required', 'date_format:Y-m-d\TH:i'],
            'end_date' => ['required', 'date_format:Y-m-d\TH:i', 'after:start_date'],
            'status' => ['required', Rule::in(RegistrationPeriod::STATUSES)],
            'min_credits' => ['required', 'integer', 'between:0,2147483647'],
            'max_credits' => ['required', 'integer', 'between:0,2147483647',
                Rule::when($this->integer('max_credits') > 0, 'gte:min_credits')],
        ];
    }

    public function messages(): array
    {
        return [
            'period_name.required' => 'Vui lòng nhập tên đợt đăng ký.',
            'period_name.string' => 'Tên đợt đăng ký phải là văn bản.',
            'period_name.max' => 'Tên đợt đăng ký tối đa 255 ký tự.',
            'semester_id.required' => 'Vui lòng chọn học kỳ.',
            'semester_id.integer' => 'Học kỳ không hợp lệ.',
            'semester_id.exists' => 'Học kỳ đã chọn không tồn tại.',
            'start_date.required' => 'Vui lòng nhập thời gian mở.',
            'start_date.date_format' => 'Thời gian mở không hợp lệ.',
            'end_date.required' => 'Vui lòng nhập thời gian đóng.',
            'end_date.date_format' => 'Thời gian đóng không hợp lệ.',
            'end_date.after' => 'Thời gian đóng phải sau thời gian mở.',
            'status.required' => 'Vui lòng chọn trạng thái đợt.',
            'status.in' => 'Trạng thái đợt đăng ký không hợp lệ.',
            'min_credits.*' => 'Tín chỉ tối thiểu phải là số nguyên không âm.',
            'max_credits.*' => 'Tín chỉ tối đa phải là số nguyên không âm.',
            'max_credits.gte' => 'Tín chỉ tối đa phải từ mức tối thiểu trở lên, hoặc bằng 0 nếu không giới hạn.',
        ];
    }
}
