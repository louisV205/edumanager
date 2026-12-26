<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivity;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ThongBaoController extends Controller
{
    private const SCOPES = ['Toàn trường', 'Sinh viên', 'Giảng viên'];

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
            $query->published();
        } elseif ($statusFilter === 'Đã lên lịch') {
            $query->where('status', 'Đã lên lịch')->where('published_at', '>', now());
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
        if ($paginator->currentPage() > $paginator->lastPage()) {
            return redirect()->to($paginator->url($paginator->lastPage()));
        }

        $notifications = $paginator->getCollection()->map(function (Notification $n) {
            $status = match (true) {
                $n->status === 'Bản nháp' => 'Bản nháp',
                $n->published_at?->isFuture() => 'Đã lên lịch',
                default => 'Đã thông báo',
            };
            $hasDate = ! empty($n->published_at) && $status !== 'Bản nháp';
            $dt = $hasDate ? $n->published_at->timezone('Asia/Ho_Chi_Minh') : null;

            return [
                'id' => $n->id,
                'title' => $n->title,
                'content' => $n->content,
                'scope' => in_array($n->scope, ['Tất cả', 'Sinh viên & giảng viên']) ? 'Toàn trường' : $n->scope,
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

    public function store(Request $request): RedirectResponse
    {
        $notice = new Notification(['created_by_user_id' => $request->user()->id]);
        $notice->fill($this->content($request, $notice));
        $status = $request->validate(['status' => 'required|in:Đã lên lịch,Đã thông báo,Bản nháp'])['status'];
        $notice->status = $status;
        $notice->published_at = match ($status) {
            'Đã lên lịch' => $this->scheduledTime($request),
            'Đã thông báo' => now(),
            default => null,
        };

        return $this->save($notice, 'Đã tạo thông báo.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $notice = Notification::findOrFail($id);
        $notice->fill($this->content($request, $notice));

        return $this->save($notice, 'Đã cập nhật thông báo.');
    }

    public function publish(int $id): RedirectResponse
    {
        $notice = Notification::findOrFail($id);
        $notice->status = 'Đã thông báo';
        $notice->published_at = now();

        return $this->save($notice, 'Đã phát hành thông báo.');
    }

    public function schedule(Request $request, int $id): RedirectResponse
    {
        $notice = Notification::findOrFail($id);
        $notice->status = 'Đã lên lịch';
        $notice->published_at = $this->scheduledTime($request);

        return $this->save($notice, 'Đã lên lịch thông báo theo giờ Việt Nam.');
    }

    private function content(Request $request, Notification $notice): array
    {
        $scopes = self::SCOPES;
        if ($notice->exists) {
            $scopes[] = $notice->scope;
        }

        return $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string|max:20000',
            'scope' => ['required', Rule::in($scopes)],
        ], [
            'title.required' => 'Hãy nhập tiêu đề thông báo.',
            'title.max' => 'Tiêu đề tối đa 200 ký tự.',
            'content.required' => 'Hãy nhập nội dung thông báo.',
            'content.max' => 'Nội dung tối đa 20.000 ký tự.',
            'scope.*' => 'Hãy chọn nhóm người nhận trong danh sách.',
        ]);
    }

    private function scheduledTime(Request $request): Carbon
    {
        $data = $request->validate(['published_at' => ['required', 'date_format:Y-m-d\TH:i']], [
            'published_at.*' => 'Hãy chọn ngày và giờ gửi thông báo.',
        ]);
        $time = Carbon::parse($data['published_at'], 'Asia/Ho_Chi_Minh')->timezone(config('app.timezone'));
        if (! $time->isFuture()) {
            throw ValidationException::withMessages(['published_at' => 'Giờ gửi phải sau thời điểm hiện tại.']);
        }

        return $time;
    }

    private function save(Notification $notice, string $message): RedirectResponse
    {
        DB::transaction(function () use ($notice) {
            if ($notice->exists) {
                Notification::whereKey($notice->id)->lockForUpdate()->firstOrFail();
            }
            $notice->save();
            // Gắn người nhận trước. Hộp thư chỉ hiển thị khi tới giờ phát hành.
            if ($notice->status !== 'Bản nháp' && in_array($notice->scope, self::SCOPES, true)) {
                $roles = match ($notice->scope) {
                    'Sinh viên' => ['sinh_vien'],
                    'Giảng viên' => ['giang_vien'],
                    default => ['sinh_vien', 'giang_vien'],
                };
                $ids = User::where('is_active', true)->whereIn('role', $roles)->pluck('id');
                $current = $notice->recipients()->allRelatedIds();
                $notice->recipients()->detach($current->diff($ids));
                $notice->recipients()->attach($ids->diff($current));
            }
            AdminActivity::record(auth()->user(), request()->route()->getName(), $notice);
        });

        return redirect()->route('admin.thongbao', $this->listFilters())->with('success', $message);
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::transaction(function () use ($id) {
            $notice = Notification::lockForUpdate()->findOrFail($id);
            $notice->delete();
            AdminActivity::record(auth()->user(), 'admin.thongbao.destroy', $notice);
        });

        return redirect()->route('admin.thongbao', $this->listFilters())->with('success', 'Đã xóa thông báo.');
    }
}
