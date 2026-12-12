<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HocKyController extends Controller
{
    /**
     * Danh sách 12 học kỳ mẫu chuẩn Figma (10 dòng trang 1 + 2 dòng trang 2)
     */
    protected function getDefaultSemesters(): array
    {
        return [
            ['id' => 1,  'semester_code' => 'HK1-2026-2027', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2026–2027', 'start_date' => '2026-09-01', 'end_date' => '2027-01-18', 'status' => 'Đang diễn ra'],
            ['id' => 2,  'semester_code' => 'HK2-2026-2027', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2026–2027', 'start_date' => '2027-02-01', 'end_date' => '2027-06-30', 'status' => 'Sắp diễn ra'],
            ['id' => 3,  'semester_code' => 'HK2-2025-2026', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2025–2026', 'start_date' => '2026-02-02', 'end_date' => '2026-06-20', 'status' => 'Đã kết thúc'],
            ['id' => 4,  'semester_code' => 'HK1-2025-2026', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2025–2026', 'start_date' => '2025-09-02', 'end_date' => '2026-01-16', 'status' => 'Đã kết thúc'],
            ['id' => 5,  'semester_code' => 'HK2-2024-2025', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2024–2025', 'start_date' => '2025-02-03', 'end_date' => '2025-06-20', 'status' => 'Đã kết thúc'],
            ['id' => 6,  'semester_code' => 'HK1-2024-2025', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2024–2025', 'start_date' => '2024-09-03', 'end_date' => '2025-01-17', 'status' => 'Đã kết thúc'],
            ['id' => 7,  'semester_code' => 'HK2-2023-2024', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2023–2024', 'start_date' => '2024-02-19', 'end_date' => '2024-06-28', 'status' => 'Đã kết thúc'],
            ['id' => 8,  'semester_code' => 'HK1-2023-2024', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2023–2024', 'start_date' => '2023-09-05', 'end_date' => '2024-01-19', 'status' => 'Đã kết thúc'],
            ['id' => 9,  'semester_code' => 'HK2-2022-2023', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2022–2023', 'start_date' => '2023-02-06', 'end_date' => '2023-06-20', 'status' => 'Đã kết thúc'],
            ['id' => 10, 'semester_code' => 'HK1-2022-2023', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2022–2023', 'start_date' => '2022-09-05', 'end_date' => '2023-01-20', 'status' => 'Đã kết thúc'],
            ['id' => 11, 'semester_code' => 'HK2-2021-2022', 'semester_name' => 'Học kỳ 2', 'academic_year' => '2021–2022', 'start_date' => '2022-02-07', 'end_date' => '2022-06-18', 'status' => 'Đã kết thúc'],
            ['id' => 12, 'semester_code' => 'HK1-2021-2022', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2021–2022', 'start_date' => '2021-09-06', 'end_date' => '2022-01-21', 'status' => 'Đã kết thúc'],
        ];
    }

    /**
     * Lấy danh sách học kỳ (ưu tiên MySQL, fallback sang Session)
     */
    protected function loadAllSemesters(): array
    {
        try {
            $rows = Semester::orderByDesc('start_date')->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(fn ($s) => [
                    'id' => $s->id,
                    'semester_code' => $s->semester_code,
                    'semester_name' => $s->semester_name,
                    'academic_year' => $s->academic_year,
                    'start_date' => Carbon::parse($s->start_date)->format('Y-m-d'),
                    'end_date' => Carbon::parse($s->end_date)->format('Y-m-d'),
                    'status' => $s->status,
                ])->all();
            }
        } catch (\Exception $e) {
            // MySQL chưa bật -> sử dụng dữ liệu session dự phòng
        }

        if (!session()->has('admin_semesters')) {
            session(['admin_semesters' => $this->getDefaultSemesters()]);
        }

        return session('admin_semesters');
    }

    /**
     * Hiển thị danh sách học kỳ kèm tìm kiếm, lọc trạng thái và phân trang
     */
    public function index(Request $request)
    {
        $userName = session('user_name', 'Trần Thu Hà');
        $userInitials = 'TH';
        $userRoleLabel = 'Phòng Đào tạo · Quản trị viên';

        $keyword = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $allSemesters = $this->loadAllSemesters();

        $filtered = array_values(array_filter($allSemesters, function ($item) use ($keyword, $statusFilter) {
            if ($statusFilter !== '' && ($item['status'] ?? '') !== $statusFilter) {
                return false;
            }
            if ($keyword !== '') {
                $haystack = mb_strtolower(
                    ($item['semester_code'] ?? '') . ' ' .
                    ($item['semester_name'] ?? '') . ' ' .
                    ($item['academic_year'] ?? '')
                );
                if (!str_contains($haystack, mb_strtolower($keyword))) {
                    return false;
                }
            }
            return true;
        }));

        // Chuẩn hóa format hiển thị
        $formatted = array_map(function ($item) {
            $item['start_date_fmt'] = Carbon::parse($item['start_date'])->format('d/m/Y');
            $item['end_date_fmt'] = Carbon::parse($item['end_date'])->format('d/m/Y');
            $item['full_label'] = $item['semester_name'] . ' · Năm học ' . $item['academic_year'];
            return $item;
        }, $filtered);

        $perPage = 10;
        $totalCount = count($formatted);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));
        $currentPage = max(1, min((int) $request->query('page', 1), $totalPages));
        $offset = ($currentPage - 1) * $perPage;
        $semesters = array_slice($formatted, $offset, $perPage);

        $fromItem = $totalCount > 0 ? $offset + 1 : 0;
        $toItem = min($offset + $perPage, $totalCount);

        return view('admin.hoc-ky', compact(
            'userName',
            'userInitials',
            'userRoleLabel',
            'semesters',
            'keyword',
            'statusFilter',
            'totalCount',
            'totalPages',
            'currentPage',
            'fromItem',
            'toItem'
        ));
    }

    /**
     * Tạo học kỳ mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester_code' => 'required|string|max:40',
            'semester_full_name' => 'required|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Sắp diễn ra,Đang diễn ra,Đã kết thúc',
        ], [
            'semester_code.required' => 'Vui lòng nhập mã học kỳ.',
            'semester_full_name.required' => 'Vui lòng nhập tên học kỳ / năm học.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu.',
            'end_date.required' => 'Vui lòng chọn ngày kết thúc.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'status.in' => 'Trạng thái phải là Sắp diễn ra, Đang diễn ra hoặc Đã kết thúc.',
        ]);

        [$semesterName, $academicYear] = $this->parseSemesterLabel($validated['semester_full_name']);
        $code = strtoupper(trim($validated['semester_code']));

        try {
            Semester::updateOrCreate(
                ['semester_code' => $code],
                [
                    'semester_name' => $semesterName,
                    'academic_year' => $academicYear,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'status' => $validated['status'],
                    'is_active' => $validated['status'] === 'Đang diễn ra',
                ]
            );
        } catch (\Exception $e) {
            // Lưu vào session khi dùng dữ liệu dự phòng
            $list = session('admin_semesters', $this->getDefaultSemesters());
            $maxId = empty($list) ? 0 : max(array_column($list, 'id'));
            array_unshift($list, [
                'id' => $maxId + 1,
                'semester_code' => $code,
                'semester_name' => $semesterName,
                'academic_year' => $academicYear,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
            ]);
            session(['admin_semesters' => $list]);
        }

        return redirect()->route('admin.hocky')
            ->with('success', "Đã tạo học kỳ {$code} thành công.");
    }

    /**
     * Chỉnh sửa thông tin học kỳ
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'semester_code' => 'required|string|max:40',
            'semester_full_name' => 'required|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Sắp diễn ra,Đang diễn ra,Đã kết thúc',
        ]);

        [$semesterName, $academicYear] = $this->parseSemesterLabel($validated['semester_full_name']);
        $code = strtoupper(trim($validated['semester_code']));

        try {
            $semester = Semester::find($id);
            if ($semester) {
                $semester->update([
                    'semester_code' => $code,
                    'semester_name' => $semesterName,
                    'academic_year' => $academicYear,
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'status' => $validated['status'],
                    'is_active' => $validated['status'] === 'Đang diễn ra',
                ]);
            }
        } catch (\Exception $e) {
            $list = session('admin_semesters', $this->getDefaultSemesters());
            foreach ($list as &$item) {
                if ((int) $item['id'] === (int) $id) {
                    $item['semester_code'] = $code;
                    $item['semester_name'] = $semesterName;
                    $item['academic_year'] = $academicYear;
                    $item['start_date'] = $validated['start_date'];
                    $item['end_date'] = $validated['end_date'];
                    $item['status'] = $validated['status'];
                    break;
                }
            }
            session(['admin_semesters' => $list]);
        }

        return redirect()->route('admin.hocky')
            ->with('success', "Đã cập nhật học kỳ {$code}.");
    }

    /**
     * Xóa học kỳ
     */
    public function destroy($id)
    {
        try {
            $semester = Semester::find($id);
            if ($semester) {
                $semester->delete();
            }
        } catch (\Exception $e) {
            $list = session('admin_semesters', $this->getDefaultSemesters());
            $list = array_values(array_filter($list, fn ($item) => (int) $item['id'] !== (int) $id));
            session(['admin_semesters' => $list]);
        }

        return redirect()->route('admin.hocky')
            ->with('success', 'Đã xóa học kỳ khỏi danh mục.');
    }

    /**
     * Tách chuỗi "Học kỳ 1 · Năm học 2026–2027" thành tên học kỳ và năm học
     */
    protected function parseSemesterLabel(string $fullLabel): array
    {
        $parts = preg_split('/[·\/]/u', $fullLabel, 2);
        $name = trim($parts[0] ?? $fullLabel);
        $year = isset($parts[1]) ? trim(str_ireplace('Năm học', '', $parts[1])) : '2026–2027';

        return [$name ?: 'Học kỳ 1', $year ?: '2026–2027'];
    }
}
