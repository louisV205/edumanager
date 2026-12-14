<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PDOException;

class ThongBaoController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $student = $user->student;
        $userName = $student->fullname;
        $userCode = $student->student_code;
        $userInitials = mb_strtoupper(mb_substr($userName, 0, 1));
        $semester = Semester::where('is_active', true)->first();
        $semesterBadge = $semester ? $semester->semester_name.' · '.$semester->academic_year : 'Chưa có học kỳ';

        $route = 'sinhvien.thongbao';
        $tab = $request->string('tab')->toString();
        $currentTab = in_array($tab, ['unread', 'read', 'archived'], true) ? $tab : 'all';
        $keyword = $request->string('keyword')->trim()->limit(100, '')->toString();

        $inbox = $this->hopThu($user);
        $unreadCount = (clone $inbox)->wherePivot('is_read', false)->count();
        $totalCount = (clone $inbox)->count();

        if ($currentTab === 'archived') {
            $inbox = $user->notifications()->published()->wherePivotNotNull('archived_at');
        } elseif ($currentTab !== 'all') {
            $inbox->wherePivot('is_read', $currentTab === 'read');
        }
        if ($keyword !== '') {
            $inbox->where(fn ($search) => $search->where('notifications.title', 'like', "%{$keyword}%")
                ->orWhere('notifications.content', 'like', "%{$keyword}%"));
        }
        $relations = ['author', 'section.course'];
        $notices = $inbox->with($relations)->orderByDesc('published_at')->orderByDesc('notifications.id')->paginate(12)->withQueryString();
        $selectedNotice = $notices->first();
        if ($request->filled('id')) {
            $id = $request->integer('id');
            $selectedNotice = $notices->firstWhere('id', $id);
            if (! $selectedNotice) {
                $notice = $user->notifications()->published()->with($relations)->whereKey($id)->firstOrFail();
                $selectedNotice = $currentTab === 'all' && $keyword === '' && $this->hopThu($user)->whereKey($id)->exists() ? $notice : $notices->first();
            }
        }

        return view('sinhvien.thong-bao', compact(
            'userName', 'userCode', 'userInitials', 'semesterBadge', 'route', 'currentTab', 'keyword', 'notices',
            'selectedNotice', 'totalCount', 'unreadCount'
        ));
    }

    public function markRead(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        try {
            $this->hopThu($user)->whereKey($id)->firstOrFail();
            $this->danhDauDaDoc($user, $id);
        } catch (PDOException $exception) {
            report($exception);

            return redirect()->route('sinhvien.thongbao')
                ->with('error', 'Không thể cập nhật trạng thái đã đọc. Vui lòng thử lại.');
        }

        $filters = $request->only('tab', 'keyword');
        if ($request->input('tab') !== 'unread') {
            $filters['id'] = $id;
            $filters += $request->only('page');
        }

        return redirect()->route('sinhvien.thongbao', $filters)
            ->with('success', 'Đã đánh dấu thông báo là đã đọc.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $user = $request->user();
        $redirect = redirect()->route('sinhvien.thongbao', $request->only('tab', 'keyword'));

        try {
            $this->danhDauDaDoc($user);
        } catch (PDOException $exception) {
            report($exception);

            return $redirect->with('error', 'Không thể cập nhật trạng thái đã đọc. Vui lòng thử lại.');
        }

        return $redirect->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    private function hopThu(User $user): BelongsToMany
    {
        return $user->notifications()->published()->wherePivotNull('archived_at');
    }

    private function danhDauDaDoc(User $user, ?int $id = null): void
    {
        $query = DB::table('notification_recipients')->where('user_id', $user->id)->whereNull('archived_at')->where('is_read', false)
            ->whereIn('notification_id', Notification::published()->select('id'));
        if ($id !== null) {
            $query->where('notification_id', $id);
        }

        $now = now();
        $query->update(['is_read' => true, 'read_at' => $now, 'updated_at' => $now]);
    }
}
