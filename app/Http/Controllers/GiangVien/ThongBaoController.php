<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongBaoController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị danh sách và chi tiết thông báo giảng viên từ MySQL
     */
    public function index(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);

        $dbNotices = $this->lecturerNotificationsQuery($lecturer)
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $readMap = $lecturer->user_id
            ? DB::table('notification_recipients')
                ->where('user_id', $lecturer->user_id)
                ->whereIn('notification_id', $dbNotices->pluck('id'))
                ->pluck('is_read', 'notification_id')
            : collect();

        $allNotices = $dbNotices->map(function ($item) use ($readMap) {
            $dt = $item->published_at ? Carbon::parse($item->published_at) : Carbon::now();
            $group = $dt->isToday()
                ? 'HÔM NAY'
                : ($dt->greaterThanOrEqualTo(Carbon::now()->subDays(7)) ? 'TUẦN NÀY' : 'TRƯỚC ĐÓ');

            $isRead = (bool) ($readMap[$item->id] ?? false);

            $senderName = match ($item->scope) {
                'Khoa Công nghệ thông tin' => 'Khoa Công nghệ thông tin',
                'Lớp học phần' => 'Thông báo lớp học phần',
                default => 'Phòng Đào tạo',
            };

            return [
                'id' => $item->id,
                'title' => $item->title,
                'sender' => $senderName,
                'sender_initials' => $senderName === 'Khoa Công nghệ thông tin' ? 'CN' : 'ĐT',
                'sender_scope' => $item->scope === 'Giảng viên' ? 'Gửi đến giảng viên' : 'Phạm vi: ' . $item->scope,
                'date' => $dt->format('d/m/Y · H:i'),
                'date_full' => $dt->format('d/m/Y \l\ú\c H:i'),
                'group' => $group,
                'is_unread' => !$isRead,
                'is_archived' => false,
                'tag' => $item->scope === 'Lớp học phần' ? 'Lớp học phần' : 'Học vụ',
                'snippet' => mb_strimwidth((string) $item->content, 0, 130, '...'),
                'content_paragraphs' => array_values(array_filter(preg_split('/\r\n|\r|\n/', (string) $item->content) ?: [])),
                'related_course' => null,
                'action_link' => url('/giang-vien/lop-hoc-phan'),
                'action_text' => 'Xem lớp học phần',
            ];
        })->all();

        // Lọc theo Tab
        $currentTab = $request->query('tab', 'all');
        $filteredNotices = $allNotices;

        if ($currentTab === 'unread') {
            $filteredNotices = array_filter($filteredNotices, fn ($n) => $n['is_unread']);
        } elseif ($currentTab === 'read') {
            $filteredNotices = array_filter($filteredNotices, fn ($n) => !$n['is_unread']);
        } elseif ($currentTab === 'archived') {
            $filteredNotices = array_filter($filteredNotices, fn ($n) => $n['is_archived']);
        }

        // Tìm kiếm theo keyword
        $keyword = trim((string) $request->query('keyword', ''));
        if ($keyword !== '') {
            $filteredNotices = array_filter($filteredNotices, function ($n) use ($keyword) {
                return mb_stripos($n['title'], $keyword) !== false
                    || mb_stripos($n['snippet'], $keyword) !== false
                    || mb_stripos($n['sender'], $keyword) !== false;
            });
        }

        // Nhóm thông báo theo thời gian
        $groupedNotices = [];
        foreach ($filteredNotices as $n) {
            $groupedNotices[$n['group']][] = $n;
        }

        // Thông báo được chọn xem chi tiết bên phải
        $selectedId = (int) $request->query('id', $allNotices[0]['id'] ?? 0);
        $selectedNotice = collect($allNotices)->firstWhere('id', $selectedId) ?? ($allNotices[0] ?? null);

        $totalCount = count($allNotices);
        $unreadCount = count(array_filter($allNotices, fn ($n) => $n['is_unread']));

        return view('giangvien.thong-bao', array_merge($header, compact(
            'currentTab',
            'keyword',
            'groupedNotices',
            'selectedNotice',
            'selectedId',
            'totalCount',
            'unreadCount'
        )));
    }

    /**
     * Đánh dấu 1 thông báo đã đọc vào bảng notification_recipients
     */
    public function markRead(Request $request, $id)
    {
        $lecturer = $this->resolveLecturer();

        if ($lecturer->user_id) {
            DB::table('notification_recipients')->updateOrInsert(
                [
                    'notification_id' => (int) $id,
                    'user_id' => $lecturer->user_id,
                ],
                [
                    'is_read' => true,
                    'read_at' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return redirect()->route('giangvien.thongbao', ['id' => $id])
            ->with('success', 'Đã đánh dấu thông báo là đã đọc.');
    }

    /**
     * Đánh dấu tất cả thông báo là đã đọc vào bảng notification_recipients
     */
    public function markAllRead()
    {
        $lecturer = $this->resolveLecturer();
        $noticeIds = $this->lecturerNotificationsQuery($lecturer)->pluck('id');

        if ($lecturer->user_id) {
            foreach ($noticeIds as $nid) {
                DB::table('notification_recipients')->updateOrInsert(
                    [
                        'notification_id' => $nid,
                        'user_id' => $lecturer->user_id,
                    ],
                    [
                        'is_read' => true,
                        'read_at' => now(),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }

        return redirect()->route('giangvien.thongbao')
            ->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
