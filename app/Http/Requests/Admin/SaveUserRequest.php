<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SaveUserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'username' => ['required', 'alpha_dash:ascii', 'max:100', Rule::unique('users')->ignore($userId)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'role' => ['required', Rule::in(['admin', 'giang_vien', 'sinh_vien']), Rule::exists('roles', 'name')],
            'is_active' => ['required', 'boolean'],
            'unit' => ['nullable', 'string', 'max:255'],
            'password' => self::passwordRules($userId === null),
        ];
    }

    public static function passwordRules(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable', 'string', 'max:72', Password::min(8)->letters()->numbers(),
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('Mật khẩu vượt quá 72 byte. Hãy dùng mật khẩu ngắn hơn.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Vui lòng nhập :attribute.',
            '*.max' => ':attribute vượt quá độ dài cho phép.',
            '*.string' => ':attribute phải là văn bản.',
            'username.alpha_dash' => 'Tên đăng nhập chỉ dùng chữ cái không dấu, số, dấu gạch ngang hoặc gạch dưới.',
            'username.unique' => 'Tên đăng nhập đã được sử dụng.',
            'email.unique' => 'Email đã được sử dụng.',
            'email.email' => 'Email không hợp lệ.',
            'role.in' => 'Vai trò không hợp lệ.',
            'role.exists' => 'Vai trò chưa được cấu hình.',
            'is_active.boolean' => 'Trạng thái tài khoản không hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự và chứa cả chữ và số.',
            'password.letters' => 'Mật khẩu phải có ít nhất một chữ cái.',
            'password.numbers' => 'Mật khẩu phải có ít nhất một chữ số.',
        ];
    }

    public function attributes(): array
    {
        return [
            'username' => 'tên đăng nhập', 'name' => 'họ và tên', 'email' => 'email',
            'role' => 'vai trò', 'is_active' => 'trạng thái', 'unit' => 'đơn vị / lớp',
            'password' => 'mật khẩu',
        ];
    }
}
