<?php

namespace App\Http\Controllers\GiangVien\Concerns;

use App\Models\CourseSection;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait InteractsWithLecturerContext
{
    protected function resolveLecturer(): Lecturer
    {
        return Auth::user()->lecturer->loadMissing('user');
    }

    /**
     * Lấy danh sách học kỳ và học kỳ đang chọn từ DB
     */
    protected function resolveSemesterContext(Request $request): array
    {
        $semesters = Semester::orderByDesc('start_date')->orderByDesc('id')->get();

        $requestedId = $request->query('semester_id');
        if ($requestedId) {
            session(['gv_semester_id' => (int) $requestedId]);
        }

        $selectedId = session('gv_semester_id');
        $activeSemester = $selectedId ? $semesters->firstWhere('id', (int) $selectedId) : null;
        if (! $activeSemester) {
            $activeSemester = $semesters->firstWhere('is_active', true) ?? $semesters->first();
        }

        $semesterBadge = $activeSemester
            ? (preg_match('/\d{4}/', (string) $activeSemester->semester_name)
                ? $activeSemester->semester_name
                : $activeSemester->semester_name.' · '.$activeSemester->academic_year)
            : 'Chưa có học kỳ';

        return [$semesters, $activeSemester, $semesterBadge];
    }

    /**
     * Tạo thông tin hiển thị trên Topbar cho giảng viên
     */
    protected function buildHeaderContext(Lecturer $lecturer, Request $request): array
    {
        $userName = $lecturer->fullname;
        $userCode = $lecturer->lecturer_code;
        $words = preg_split('/\s+/u', trim($userName)) ?: [];
        $userInitials = count($words) >= 2
            ? mb_strtoupper(mb_substr($words[count($words) - 2], 0, 1).mb_substr($words[count($words) - 1], 0, 1))
            : mb_strtoupper(mb_substr($userName, 0, 2));

        [$semesters, $activeSemester, $semesterBadge] = $this->resolveSemesterContext($request);

        $unreadNoticeCount = $this->countUnreadNotifications($lecturer);

        return compact(
            'userName',
            'userCode',
            'userInitials',
            'semesters',
            'activeSemester',
            'semesterBadge',
            'unreadNoticeCount'
        );
    }

    /**
     * Query builder cho các thông báo dành cho giảng viên
     */
    protected function lecturerNotificationsQuery(Lecturer $lecturer, bool $includeArchived = false)
    {
        $sectionIds = CourseSection::where('lecturer_id', $lecturer->id)->pluck('id');

        return Notification::published()
            ->unless($includeArchived, fn ($q) => $q->whereNotIn('notifications.id', DB::table('notification_recipients')->where('user_id', $lecturer->user_id)->whereNotNull('archived_at')->select('notification_id')))
            ->where(function ($q) use ($lecturer, $sectionIds) {
                $q->whereIn('scope', ['Giảng viên', 'Tất cả', 'Toàn trường', 'Sinh viên & giảng viên'])
                    ->orWhere('scope', $lecturer->department);

                if ($sectionIds->isNotEmpty()) {
                    $q->orWhere(function ($sub) use ($sectionIds) {
                        $sub->where('scope', 'Lớp học phần')
                            ->whereIn('section_id', $sectionIds);
                    });
                }
            });
    }

    /**
     * Đếm số thông báo chưa đọc của giảng viên từ bảng notification_recipients
     */
    protected function countUnreadNotifications(Lecturer $lecturer): int
    {
        $noticeIds = $this->lecturerNotificationsQuery($lecturer)->pluck('id');
        if ($noticeIds->isEmpty() || ! $lecturer->user_id) {
            return 0;
        }

        $readCount = DB::table('notification_recipients')
            ->where('user_id', $lecturer->user_id)
            ->whereIn('notification_id', $noticeIds)
            ->where('is_read', true)
            ->count();

        return max(0, $noticeIds->count() - $readCount);
    }
}
