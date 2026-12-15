<?php

namespace App\Http\Controllers;

use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    use InteractsWithLecturerContext;

    public function __invoke(Request $request, int $id): RedirectResponse
    {
        $request->validate(['archive' => 'required|boolean']);
        $user = $request->user();
        $archive = $request->boolean('archive');
        DB::transaction(function () use ($id, $user, $archive) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($user->isLecturer()) {
                $this->lecturerNotificationsQuery($user->lecturer, true)->whereKey($id)->firstOrFail();
                $user->notifications()->syncWithoutDetaching([$id]);
            } else {
                $user->notifications()->published()->whereKey($id)->firstOrFail();
            }
            $user->notifications()->updateExistingPivot($id, ['archived_at' => $archive ? now() : null]);
        });

        return redirect()->route($user->isLecturer() ? 'giangvien.thongbao' : 'sinhvien.thongbao', ['tab' => $archive ? 'archived' : 'all', 'id' => $id])
            ->with('success', $archive ? 'Đã lưu trữ thông báo.' : 'Đã đưa thông báo trở lại hộp thư.');
    }
}
