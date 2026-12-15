<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\User;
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

        $archived = $request->query('tab') === 'archived';
        $dbNotices = $this->lecturerNotificationsQuery($lecturer, $archived)
            ->when($archived, fn ($q) => $q->whereIn('notifications.id', DB::table('notification_recipients')->where('user_id', $lecturer->user_id)->whereNotNull('archived_at')->select('notification_id')))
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
            $dt = $item->published_at ? $item->published_at->timezone('Asia/Ho_Chi_Minh') : Carbon::now('Asia/Ho_Chi_Minh');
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
                'sender_scope' => $item->scope === 'Giảng viên' ? 'Gửi đến giảng viên' : 'Phạm vi: '.$item->scope,
                'date' => $dt->format('d/m/Y · H:i'),
                'date_full' => $dt->format('d/m/Y \l\ú\c H:i'),
                'group' => $group,
                'is_unread' => ! $isRead,
                'tag' => $item->scope === 'Lớp học phần' ? 'Lớp học phần' : 'Học vụ',
                'snippet' => mb_strimwidth((string) $item->content, 0, 130, '...'),
                'content_paragraphs' => array_values(array_filter(preg_split('/\r\n|\r|\n/', (string) $item->content) ?: [])),
                'related_course' => null,
                'action_link' => $item->section_id ? route('giangvien.lophocphan') : null,
                'action_text' => 'Xem lớp học phần',
            ];
        })->all();

        // Lọc theo Tab
        $tab = $request->query('tab');
        $currentTab = in_array($tab, ['unread', 'read', 'archived'], true) ? $tab : 'all';
        $filteredNotices = $allNotices;

        if ($currentTab === 'unread') {
            $filteredNotices = array_filter($filteredNotices, fn ($n) => $n['is_unread']);
        } elseif ($currentTab === 'read') {
            $filteredNotices = array_filter($filteredNotices, fn ($n) => ! $n['is_unread']);
        }

        // Tìm kiếm theo keyword
        $keyword = $request->string('keyword')->trim()->limit(100, '')->toString();
        if ($keyword !== '') {
            $filteredNotices = array_filter($filteredNotices, function ($n) use ($keyword) {
                return mb_stripos($n['title'], $keyword) !== false
                    || mb_stripos(implode(' ', $n['content_paragraphs']), $keyword) !== false
                    || mb_stripos($n['sender'], $keyword) !== false;
            });
        }

        // Nhóm thông báo theo thời gian
        $groupedNotices = [];
        foreach ($filteredNotices as $n) {
            $groupedNotices[$n['group']][] = $n;
        }

        // Thông báo được chọn xem chi tiết bên phải
        $filtered = collect($filteredNotices);
        $selectedNotice = $filtered->firstWhere('id', $request->integer('id')) ?? $filtered->first();
        $selectedId = $selectedNotice['id'] ?? null;

        $totalCount = $archived ? $this->lecturerNotificationsQuery($lecturer)->count() : count($allNotices);
        $unreadCount = $header['unreadNoticeCount'] ?? count(array_filter($allNotices, fn ($n) => $n['is_unread']));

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

        $notice = $this->lecturerNotificationsQuery($lecturer)->findOrFail($id);
        $this->readNotices($lecturer->user, [$notice->id]);

        $filters = $request->only('tab', 'keyword');
        if ($request->input('tab') !== 'unread') {
            $filters['id'] = $id;
        }

        return redirect()->route('giangvien.thongbao', $filters)
            ->with('success', 'Đã đánh dấu thông báo là đã đọc.');
    }

    /**
     * Đánh dấu tất cả thông báo là đã đọc vào bảng notification_recipients
     */
    public function markAllRead(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $noticeIds = $this->lecturerNotificationsQuery($lecturer)->pluck('id');

        $this->readNotices($lecturer->user, $noticeIds->all());

        return redirect()->route('giangvien.thongbao', $request->only('tab', 'keyword'))
            ->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    private function readNotices(User $user, array $ids): void
    {
        DB::transaction(function () use ($user, $ids) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $existing = $user->notifications()->allRelatedIds();
            $user->notifications()->attach(array_diff($ids, $existing->all()));
            DB::table('notification_recipients')->where('user_id', $user->id)
                ->whereIn('notification_id', $ids)->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now(), 'updated_at' => now()]);
        });
    }
}
