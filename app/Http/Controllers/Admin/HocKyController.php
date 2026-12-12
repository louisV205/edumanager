<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HocKyController extends Controller
{
    /**
     * Hiển thị danh sách học kỳ thật từ MySQL kèm tìm kiếm, lọc trạng thái và phân trang
     */
    public function index(Request $request)
    {
        $screen = 'hoc-ky';
        $keyword = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $query = Semester::withCount('sections')
            ->orderByDesc('start_date')
            ->orderByDesc('id');

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('semester_code', 'like', "%{$keyword}%")
                    ->orWhere('semester_name', 'like', "%{$keyword}%")
                    ->orWhere('academic_year', 'like', "%{$keyword}%");
            });
        }

        $paginator = $query->paginate(10)->withQueryString();

        $semesters = $paginator->getCollection()->map(function (Semester $s) {
            return [
                'id' => $s->id,
                'semester_code' => $s->semester_code,
                'semester_name' => $s->semester_name,
                'academic_year' => $s->academic_year,
                'start_date' => Carbon::parse($s->start_date)->format('Y-m-d'),
                'end_date' => Carbon::parse($s->end_date)->format('Y-m-d'),
                'start_date_fmt' => Carbon::parse($s->start_date)->format('d/m/Y'),
                'end_date_fmt' => Carbon::parse($s->end_date)->format('d/m/Y'),
                'full_label' => $s->semester_name . ' · Năm học ' . $s->academic_year,
                'status' => $s->status,
                'sections_count' => $s->sections_count,
            ];
        })->all();

        $totalCount = $paginator->total();
        $totalPages = max(1, $paginator->lastPage());
        $currentPage = $paginator->currentPage();
        $fromItem = $paginator->firstItem() ?? 0;
        $toItem = $paginator->lastItem() ?? 0;

        return view('admin.hoc-ky', compact(
            'screen',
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
     * Tạo học kỳ mới và lưu vào MySQL
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester_code' => ['required', 'string', 'max:40', Rule::unique('semesters', 'semester_code')],
            'semester_full_name' => 'required|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Sắp diễn ra,Đang diễn ra,Đã kết thúc',
        ], [
            'semester_code.required' => 'Vui lòng nhập mã học kỳ.',
            'semester_code.unique' => 'Mã học kỳ này đã tồn tại trong hệ thống.',
            'semester_full_name.required' => 'Vui lòng nhập tên học kỳ / năm học.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu.',
            'end_date.required' => 'Vui lòng chọn ngày kết thúc.',
            'end_date.after' => 'Ngày kết thúc phải lớn hơn ngày bắt đầu.',
            'status.in' => 'Trạng thái phải là Sắp diễn ra, Đang diễn ra hoặc Đã kết thúc.',
        ]);

        [$semesterName, $academicYear] = $this->parseSemesterLabel($validated['semester_full_name']);
        $code = strtoupper(trim($validated['semester_code']));
        $isActive = $validated['status'] === 'Đang diễn ra';

        DB::transaction(function () use ($code, $semesterName, $academicYear, $validated, $isActive) {
            if ($isActive) {
                Semester::where('is_active', true)->update(['is_active' => false]);
            }

            Semester::create([
                'semester_code' => $code,
                'semester_name' => $semesterName,
                'academic_year' => $academicYear,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.hocky')
            ->with('success', "Đã tạo học kỳ {$code} thành công vào cơ sở dữ liệu.");
    }

    /**
     * Chỉnh sửa thông tin học kỳ trong MySQL
     */
    public function update(Request $request, $id)
    {
        $semester = Semester::findOrFail($id);

        $validated = $request->validate([
            'semester_code' => ['required', 'string', 'max:40', Rule::unique('semesters', 'semester_code')->ignore($semester->id)],
            'semester_full_name' => 'required|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Sắp diễn ra,Đang diễn ra,Đã kết thúc',
        ], [
            'semester_code.unique' => 'Mã học kỳ đã tồn tại ở bản ghi khác.',
            'end_date.after' => 'Ngày kết thúc phải lớn hơn ngày bắt đầu.',
        ]);

        [$semesterName, $academicYear] = $this->parseSemesterLabel($validated['semester_full_name']);
        $code = strtoupper(trim($validated['semester_code']));
        $isActive = $validated['status'] === 'Đang diễn ra';

        DB::transaction(function () use ($semester, $code, $semesterName, $academicYear, $validated, $isActive) {
            if ($isActive) {
                Semester::where('id', '!=', $semester->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $semester->update([
                'semester_code' => $code,
                'semester_name' => $semesterName,
                'academic_year' => $academicYear,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.hocky')
            ->with('success', "Đã cập nhật học kỳ {$code}.");
    }

    /**
     * Xóa học kỳ (kiểm tra ràng buộc lớp học phần & đợt đăng ký)
     */
    public function destroy($id)
    {
        $semester = Semester::withCount(['sections', 'registrationPeriods'])->findOrFail($id);

        if ($semester->sections_count > 0) {
            return redirect()->route('admin.hocky')
                ->withErrors(['delete' => "Không thể xóa học kỳ {$semester->semester_code} vì đang có {$semester->sections_count} lớp học phần trực thuộc."]);
        }

        if ($semester->registration_periods_count > 0) {
            return redirect()->route('admin.hocky')
                ->withErrors(['delete' => "Không thể xóa học kỳ {$semester->semester_code} vì đã gắn với {$semester->registration_periods_count} đợt đăng ký."]);
        }

        $code = $semester->semester_code;
        $semester->delete();

        return redirect()->route('admin.hocky')
            ->with('success', "Đã xóa học kỳ {$code} khỏi cơ sở dữ liệu.");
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
