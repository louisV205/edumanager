<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThongBaoController extends Controller
{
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
     * Hiển thị danh sách thông báo thật từ MySQL kèm tìm kiếm, lọc phạm vi/trạng thái và phân trang
     */
    public function index(Request $request)
    {
        $screen = 'thong-bao';
        $keyword = trim((string) $request->query('q', ''));
        $scopeFilter = trim((string) $request->query('scope', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $query = Notification::orderByDesc('published_at')->orderByDesc('id');

        if ($scopeFilter === 'Toàn trường') {
            $query->whereIn('scope', ['Toàn trường', 'Tất cả', 'Sinh viên & giảng viên']);
        } elseif ($scopeFilter === 'Sinh viên') {
            $query->where('scope', 'Sinh viên');
        } elseif ($scopeFilter === 'Giảng viên') {
            $query->where('scope', 'Giảng viên');
        }

        if ($statusFilter === 'Đã thông báo') {
            $query->whereIn('status', ['Đã thông báo', 'Đã đăng']);
        } elseif ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        $paginator = $query->paginate(10)->withQueryString();

        $notifications = $paginator->getCollection()->map(function (Notification $n) {
            $status = $this->normalizeStatus($n->status);
            $hasDate = !empty($n->published_at) && $status !== 'Bản nháp';
            $dt = $hasDate ? Carbon::parse($n->published_at) : null;

            return [
                'id' => $n->id,
                'title' => $n->title,
                'content' => $n->content,
                'scope' => $this->normalizeScope($n->scope),
                'status' => $status,
                'date_str' => $dt ? $dt->format('d/m/Y') : '—',
                'time_str' => $dt ? $dt->format('H:i') : '',
                'datetime_input' => $dt ? $dt->format('Y-m-d\TH:i') : '',
            ];
        })->all();

        $totalCount = $paginator->total();
        $totalPages = max(1, $paginator->lastPage());
        $currentPage = $paginator->currentPage();
        $fromItem = $paginator->firstItem() ?? 0;
        $toItem = $paginator->lastItem() ?? 0;

        return view('admin.thong-bao', compact(
            'screen',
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
     * Tạo thông báo mới vào MySQL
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

        if ($validated['status'] === 'Đã lên lịch' && empty($validated['published_at'])) {
            return back()->withErrors(['published_at' => 'Vui lòng chọn thời điểm gửi khi lên lịch phát hành.']);
        }

        $publishedAt = null;
        if ($validated['status'] !== 'Bản nháp') {
            $publishedAt = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s')
                : now()->format('Y-m-d H:i:s');
        }

        Notification::create([
            'created_by_user_id' => Auth::id(),
            'title' => trim($validated['title']),
            'content' => trim($validated['content']),
            'scope' => $validated['scope'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã lưu thông báo mới vào cơ sở dữ liệu.');
    }

    /**
     * Cập nhật thông báo trong MySQL
     */
    public function update(Request $request, $id)
    {
        $notice = Notification::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'scope' => 'required|in:Toàn trường,Sinh viên,Giảng viên',
            'status' => 'nullable|in:Đã lên lịch,Đã thông báo,Bản nháp',
            'published_at' => 'nullable|date',
        ]);

        $updateData = [
            'title' => trim($validated['title']),
            'content' => trim($validated['content']),
            'scope' => $validated['scope'],
        ];

        if (!empty($validated['status'])) {
            $updateData['status'] = $validated['status'];
            $updateData['published_at'] = $validated['status'] === 'Bản nháp'
                ? null
                : (!empty($validated['published_at'])
                    ? Carbon::parse($validated['published_at'])->format('Y-m-d H:i:s')
                    : ($notice->published_at ?? now()));
        }

        $notice->update($updateData);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã cập nhật thông báo trong cơ sở dữ liệu.');
    }

    /**
     * Phát hành ngay 1 thông báo (Bản nháp -> Đã thông báo)
     */
    public function publish($id)
    {
        $notice = Notification::findOrFail($id);

        $notice->update([
            'status' => 'Đã thông báo',
            'published_at' => now(),
        ]);

        return redirect()->route('admin.thongbao')
            ->with('success', "Đã phát hành thông báo \"{$notice->title}\" thành công.");
    }

    /**
     * Lên lịch phát hành thông báo
     */
    public function schedule(Request $request, $id)
    {
        $notice = Notification::findOrFail($id);

        $validated = $request->validate([
            'published_at' => 'required|date',
        ], [
            'published_at.required' => 'Vui lòng chọn thời điểm gửi thông báo.',
        ]);

        $scheduledTime = Carbon::parse($validated['published_at']);

        $notice->update([
            'status' => 'Đã lên lịch',
            'published_at' => $scheduledTime->format('Y-m-d H:i:s'),
        ]);

        return redirect()->route('admin.thongbao')
            ->with('success', 'Đã lên lịch phát hành thông báo "' . $notice->title . '" vào ' . $scheduledTime->format('d/m/Y H:i') . '.');
    }

    /**
     * Xóa thông báo khỏi MySQL
     */
    public function destroy($id)
    {
        $notice = Notification::findOrFail($id);
        $title = $notice->title;
        $notice->delete();

        return redirect()->route('admin.thongbao')
            ->with('success', "Đã xóa thông báo \"{$title}\" khỏi cơ sở dữ liệu.");
    }
}
