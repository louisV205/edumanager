<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActivity extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['admin_id', 'admin_name', 'event', 'subject_id', 'subject'];

    public static function record(User $admin, string $event, ?Model $target = null): void
    {
        $subject = match (true) {
            $target instanceof Semester => $target->semester_code,
            $target instanceof CourseSection => $target->section_code,
            $target instanceof Notification => $target->title,
            $target instanceof User => $target->username.' · '.$target->name,
            $target instanceof Student => $target->student_code.' · '.$target->fullname,
            $target instanceof Lecturer => $target->lecturer_code.' · '.$target->fullname,
            $target instanceof Course => $target->course_code.' · '.$target->course_name,
            $target instanceof RegistrationPeriod => sprintf('DK-%04d · %s', $target->id, $target->period_name),
            default => 'Cổng đăng ký học phần',
        };

        self::create([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'event' => $event,
            'subject_id' => $target?->getKey(),
            'subject' => $subject,
        ]);
    }

    public function category(): string
    {
        return match (explode('.', $this->event)[1] ?? '') {
            'grades' => 'Bảng điểm',
            'hocky' => 'Học kỳ',
            'lophocphan' => 'Lớp học phần',
            'thongbao' => 'Thông báo',
            'users' => 'Quản lý người dùng',
            'profiles' => 'Quản lý hồ sơ',
            'courses' => 'Danh mục môn học',
            'periods' => 'Đăng ký học phần',
            default => 'Quản trị',
        };
    }

    public function label(): string
    {
        return match ($this->event) {
            'admin.hocky.store' => 'Thêm học kỳ',
            'admin.hocky.update' => 'Cập nhật học kỳ',
            'admin.hocky.destroy' => 'Xóa học kỳ',
            'admin.lophocphan.store' => 'Tạo lớp học phần',
            'admin.lophocphan.update' => 'Cập nhật lớp học phần',
            'admin.lophocphan.assign' => 'Phân công giảng viên',
            'admin.lophocphan.destroy' => 'Xóa lớp học phần',
            'admin.thongbao.store' => 'Tạo thông báo',
            'admin.thongbao.update' => 'Cập nhật thông báo',
            'admin.grades.approve' => 'Phê duyệt bảng điểm',
            'admin.grades.reject' => 'Trả lại bảng điểm',
            'admin.grades.publish' => 'Công bố điểm',
            'admin.thongbao.publish' => 'Phát hành thông báo',
            'admin.thongbao.schedule' => 'Hẹn giờ thông báo',
            'admin.thongbao.destroy' => 'Xóa thông báo',
            'admin.users.store' => 'Tạo tài khoản',
            'admin.users.update' => 'Cập nhật tài khoản',
            'admin.users.lock' => 'Khóa tài khoản',
            'admin.users.unlock' => 'Mở khóa tài khoản',
            'admin.users.password' => 'Đặt lại mật khẩu',
            'admin.users.destroy' => 'Xóa tài khoản',
            'admin.profiles.store' => 'Tạo hồ sơ',
            'admin.profiles.update' => 'Cập nhật hồ sơ',
            'admin.profiles.destroy' => 'Xóa hồ sơ',
            'admin.courses.store' => 'Thêm môn học',
            'admin.courses.update' => 'Cập nhật môn học',
            'admin.courses.destroy' => 'Xóa môn học',
            'admin.periods.store' => 'Tạo đợt đăng ký',
            'admin.periods.update' => 'Cập nhật đợt đăng ký',
            'admin.periods.destroy' => 'Xóa đợt đăng ký',
            'admin.periods.open' => 'Mở cổng đăng ký',
            'admin.periods.close' => 'Đóng cổng đăng ký',
            default => 'Cập nhật quản trị',
        };
    }
}
