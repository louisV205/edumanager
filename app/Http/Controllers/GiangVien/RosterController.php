<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Services\CsvDownload;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RosterController extends Controller
{
    use InteractsWithLecturerContext;

    public function __invoke(Request $request, int $section): View|StreamedResponse
    {
        $lecturer = $this->resolveLecturer();
        $group = CourseSection::where('lecturer_id', $lecturer->id)->with(['course', 'semester', 'schedules'])->findOrFail($section);
        $members = $group->enrollments()->registered()->with('student')->get()->pluck('student')->sortBy('student_code');
        if ($request->query('export') === 'csv') {
            return CsvDownload::make('lop-'.$group->id.'.csv', ['Mã sinh viên', 'Họ tên', 'Lớp'], $members->map(fn ($person) => [$person->student_code, $person->fullname, $person->classname]));
        }

        return view('giangvien.lop-hoc-phan', $this->buildHeaderContext($lecturer, $request) + compact('group', 'members'));
    }
}
