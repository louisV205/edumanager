<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ThongBaoController extends Controller
{
    /**
     * Danh sách thông báo mẫu chuẩn Figma
     */
    protected function getDefaultNotifications(): array
    {
        return [
            ['id' => 1,  'title' => 'Lịch khóa điểm giữa kỳ',              'content' => 'Giảng viên hoàn tất điểm thành phần theo lịch học vụ đã công bố.',                   'scope' => 'Giảng viên',  'published_at' => '2026-11-20 08:30:00', 'status' => 'Đã thông báo'],
            ['id' => 2,  'title' => 'Nhắc sinh viên hoàn tất học phí',      'content' => 'Vui lòng kiểm tra công nợ và hoàn tất các khoản thu theo thời hạn của học kỳ.',      'scope' => 'Sinh viên',   'published_at' => '2026-11-19 14:15:00', 'status' => 'Đã thông báo'],
            ['id' => 3,  'title' => 'Điều chỉnh phòng học một số lớp',      'content' => 'Danh sách lớp có thay đổi phòng học đã được cập nhật trên thời khóa biểu.',          'scope' => 'Toàn trường', 'published_at' => '2026-11-18 10:00:00', 'status' => 'Đã thông báo'],
            ['id' => 4,  'title' => 'Kế hoạch đăng ký học phần học kỳ 2',   'content' => 'Thời gian đăng ký dự kiến và các hướng dẫn chuẩn bị cho học kỳ mới.',                'scope' => 'Sinh viên',   'published_at' => '2026-11-25 08:00:00', 'status' => 'Đã lên lịch'],
            ['id' => 5,  'title' => 'Lịch họp chuyên môn cuối tháng',       'content' => 'Khoa thông tin thời gian và nội dung cuộc họp chuyên môn dành cho giảng viên.',       'scope' => 'Giảng viên',  'published_at' => '2026-11-24 09:00:00', 'status' => 'Đã lên lịch'],
            ['id' => 6,  'title' => 'Hướng dẫn sử dụng cổng học tập',       'content' => 'Một số thao tác tra cứu lịch học, kết quả học tập và thông báo cá nhân.',            'scope' => 'Sinh viên',   'published_at' => '2026-11-17 16:30:00', 'status' => 'Đã thông báo'],
            ['id' => 7,  'title' => 'Cập nhật quy trình nhập điểm',         'content' => 'Tài liệu hướng dẫn lưu nháp, rà soát và hoàn tất bảng điểm đã được cập nhật.',       'scope' => 'Giảng viên',  'published_at' => '2026-11-16 11:20:00', 'status' => 'Đã thông báo'],
            ['id' => 8,  'title' => 'Thông báo lịch nghỉ lễ',               'content' => 'Lịch nghỉ và kế hoạch học bù được thông tin đến các đơn vị liên quan.',              'scope' => 'Toàn trường', 'published_at' => null,                  'status' => 'Bản nháp'],
            ['id' => 9,  'title' => 'Mở quyền đăng ký bổ sung',             'content' => 'Thông tin về đợt đăng ký bổ sung dành cho sinh viên đủ điều kiện.',                  'scope' => 'Sinh viên',   'published_at' => '2026-11-15 08:00:00', 'status' => 'Đã thông báo'],
            ['id' => 10, 'title' => 'Rà soát thông tin hồ sơ giảng viên',   'content' => 'Giảng viên kiểm tra thông tin liên hệ và đơn vị công tác trên hệ thống.',            'scope' => 'Giảng viên',  'published_at' => '2026-11-14 13:45:00', 'status' => 'Đã thông báo'],
            ['id' => 11, 'title' => 'Lịch thi kết thúc học phần học kỳ 1',  'content' => 'Phòng Đào tạo công bố lịch thi dự kiến và quy định phòng thi cho toàn trường.',      'scope' => 'Toàn trường', 'published_at' => '2026-11-26 08:00:00', 'status' => 'Đã lên lịch'],
            ['id' => 12, 'title' => 'Dự thảo quy chế đánh giá điểm rèn luyện', 'content' => 'Bản dự thảo đang chờ phê duyệt trước khi ban hành chính thức.',                   'scope' => 'Sinh viên',   'published_at' => null,                  'status' => 'Bản nháp'],
        ];
    }

    /**
     * Chuẩn hóa phạm vi từ DB sang 3 phạm vi chuẩn: Toàn trường, Sinh viên, Giảng viên
     */
    protected function normalizeScope(?string $scope): string
    {
        $s = mb_strtolower(trim((string) $scope));
        if (str_contains($s, 'giảng viên') && !str_contains($s, 'sinh viên')) {
            return 'Giảng viên';
        }
        if (str_contains($s, 'sinh viên') && !str_contains($s, 'giảng viên')) {
            return 'Sinh viên';
        }
        return 'Toàn trường';
    }

    /**
     * Chuẩn hóa trạng thái sang 3 trạng thái chuẩn: Đã lên lịch, Đã thông báo, Bản nháp
     */
    protected function normalizeStatus(?string $status): string
    {
        return match (trim((string) $status)) {
            'Đã lên lịch' => 'Đã lên lịch',
            'Bản nháp' => 'Bản nháp',
            default => 'Đã thông báo',
        };
    }

    /**
     * Tải danh sách thông báo (ưu tiên MySQL, fallback sang Session)
     */
    protected function loadAllNotifications(): array
    {
        try {
            $rows = Notification::orderByDesc('published_at')->orderByDesc('id')->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(fn ($n) => [
                    'id' => $n->id,
                    'title' => $n->title,
                    'content' => $n->content,
                    'scope' => $this->normalizeScope($n->scope),
                    'published_at' => $n->published_at ? Carbon::parse($n->published_at)->format('Y-m-d H:i:s') : null,
                    'status' => $this->normalizeStatus($n->status),
                ])->all();
            }
        } catch (\Exception $e) {
            // MySQL chưa bật -> sử dụng dữ liệu session dự phòng
        }

        if (!session()->has('admin_notifications')) {
            session(['admin_notifications' => $this->getDefaultNotifications()]);
        }

        return session('admin_notifications');
    }

    /**
     * Hiển thị danh sách thông báo kèm tìm kiếm, lọc phạm vi, lọc trạng thái và phân trang
     */
    public function index(Request $request)
    {
        $userName = session('user_name', 'Trần Thu Hà');
        $userInitials = 'TH';
        $userRoleLabel = 'Phòng Đào tạo · Quản trị viên';

        $keyword = trim((string) $request->query('q', ''));
        $scopeFilter = trim((string) $request->query('scope', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $allNotices = $this->loadAllNotifications();

        $filtered = array_values(array_filter($allNotices, function ($item) use ($keyword, $scopeFilter, $statusFilter) {
            if ($scopeFilter !== '' && ($item['scope'] ?? '') !== $scopeFilter) {
                return false;
            }
            if ($statusFilter !== '' && ($item['status'] ?? '') !== $statusFilter) {
                return false;
            }
            if ($keyword !== '') {
                $haystack = mb_strtolower(($item['title'] ?? '') . ' ' . ($item['content'] ?? ''));
                if (!str_contains($haystack, mb_strtolower($keyword))) {
                    return false;
                }
            }
            return true;
        }));

        $formatted = array_map(function ($item) {
            if (!empty($item['published_at']) && ($item['status'] ?? '') !== 'Bản nháp') {
                $dt = Carbon::parse($item['published_at']);
                $item['date_str'] = $dt->format('d/m/Y');
                $item['time_str'] = $dt->format('H:i');
                $item['datetime_input'] = $dt->format('Y-m-d\TH:i');
            } else {
                $item['date_str'] = '—';
                $item['time_str'] = '';
                $item['datetime_input'] = '';
            }
            return $item;
        }, $filtered);

        $perPage = 10;
        $totalCount = count($formatted);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));
        $currentPage = max(1, min((int) $request->query('page', 1), $totalPages));
        $offset = ($currentPage - 1) * $perPage;
        $notifications = array_slice($formatted, $offset, $perPage);

        $fromItem = $totalCount > 0 ? $offset + 1 : 0;
        $toItem = min($offset + $perPage, $totalCount);

        return view('admin.thong-bao', compact(
            'userName',
            'userInitials',
            'userRoleLabel',
            'notifications',
            'keyword',
            'scopeFilter',
            'statusFilter',
            'totalCount',
            'totalPages',
            'currentPage',
            'fromItem',
            'toItem'
        ));
    }

    /**
     * Tạo thông báo mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'scope' => 'required|in:Toàn trường,Sinh viên,Giảng viên',
            'status' => 'required|in:Đã lên lịch,Đã thông báo,Bản nháp',
            'published_at' => 'nullable|date',
        ]);

        $publishedAt = null;
        if ($validated['status'] !== 'Bản nháp') {
            $publishedAt = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s')
                : now()->format('Y-m-d H:i:s');
        }

        try {
            Notification::create([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'scope' => $validated['scope'],
                'status' => $validated['status'],
                'published_at' => $publishedAt,
            ]);
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_notifications', $this->getDefaultNotifications());
        $maxId = empty($list) ? 0 : max(array_column($list, 'id'));
        array_unshift($list, [
            'id' => $maxId + 1,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'scope' => $validated['scope'],
            'published_at' => $publishedAt,
            'status' => $validated['status'],
        ]);
        session(['admin_notifications' => $list]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã tạo thông báo mới thành công.');
    }

    /**
     * Cập nhật thông báo (Tiêu đề, Phạm vi, Nội dung cập nhật)
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'scope' => 'required|in:Toàn trường,Sinh viên,Giảng viên',
            'status' => 'nullable|in:Đã lên lịch,Đã thông báo,Bản nháp',
            'published_at' => 'nullable|date',
        ]);

        try {
            $notice = Notification::find($id);
            if ($notice) {
                $updateData = [
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'scope' => $validated['scope'],
                ];
                if (!empty($validated['status'])) {
                    $updateData['status'] = $validated['status'];
                    $updateData['published_at'] = $validated['status'] === 'Bản nháp'
                        ? null
                        : (!empty($validated['published_at']) ? Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s') : ($notice->published_at ?? now()));
                }
                $notice->update($updateData);
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_notifications', $this->getDefaultNotifications());
        foreach ($list as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['title'] = $validated['title'];
                $item['content'] = $validated['content'];
                $item['scope'] = $validated['scope'];
                if (!empty($validated['status'])) {
                    $item['status'] = $validated['status'];
                    $item['published_at'] = $validated['status'] === 'Bản nháp'
                        ? null
                        : (!empty($validated['published_at'])
                            ? Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s')
                            : ($item['published_at'] ?? now()->format('Y-m-d H:i:s')));
                }
                break;
            }
        }
        session(['admin_notifications' => $list]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã cập nhật thông báo thành công.');
    }

    /**
     * Phát hành ngay 1 thông báo (dành cho Bản nháp hoặc Gửi lại)
     */
    public function publish($id)
    {
        $nowStr = now()->format('Y-m-d H:i:s');

        try {
            $notice = Notification::find($id);
            if ($notice) {
                $notice->update([
                    'status' => 'Đã thông báo',
                    'published_at' => $nowStr,
                ]);
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_notifications', $this->getDefaultNotifications());
        $publishedTitle = '';
        foreach ($list as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['status'] = 'Đã thông báo';
                $item['published_at'] = $nowStr;
                $publishedTitle = $item['title'];
                break;
            }
        }
        session(['admin_notifications' => $list]);

        return redirect()->route('admin.thongbao')
            ->with('success', "Đã phát hành thông báo \"{$publishedTitle}\" thành công.");
    }

    /**
     * Lên lịch phát hành cho 1 thông báo đã có
     */
    public function schedule(Request $request, $id)
    {
        $validated = $request->validate([
            'published_at' => 'required|date',
        ], [
            'published_at.required' => 'Vui lòng chọn thời điểm gửi thông báo.',
        ]);

        $scheduledTime = Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s');

        try {
            $notice = Notification::find($id);
            if ($notice) {
                $notice->update([
                    'status' => 'Đã lên lịch',
                    'published_at' => $scheduledTime,
                ]);
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_notifications', $this->getDefaultNotifications());
        $scheduledTitle = '';
        foreach ($list as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['status'] = 'Đã lên lịch';
                $item['published_at'] = $scheduledTime;
                $scheduledTitle = $item['title'];
                break;
            }
        }
        session(['admin_notifications' => $list]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã lên lịch phát hành thông báo "' . $scheduledTitle . '" vào ' . Carbon::parse($scheduledTime)->format('d/m/Y H:i') . '.');
    }

    /**
     * Xóa thông báo
     */
    public function destroy($id)
    {
        try {
            $notice = Notification::find($id);
            if ($notice) {
                $notice->delete();
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_notifications', $this->getDefaultNotifications());
        $list = array_values(array_filter($list, fn ($item) => (int) $item['id'] !== (int) $id));
        session(['admin_notifications' => $list]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã xóa thông báo khỏi danh sách.');
    }
}
