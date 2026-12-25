@extends('layouts.admin-preview', ['screen' => 'duyet-diem'])
@section('title', 'Duyệt bảng điểm')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/edumanager.css') }}">
<link rel="stylesheet" href="{{ asset('css/portal.css') }}">
<style>
.sidebar { display: block; }
.semester-toolbar { flex-wrap: wrap; gap: 12px; }
.semester-toolbar select, .semester-toolbar input { max-width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; }
</style>
@endpush
@section('content')
<div class="breadcrumb">Phòng Đào tạo / Duyệt bảng điểm</div>
<div class="admin-page-head">
    <div><h1>Duyệt bảng điểm</h1>
        <p class="subtitle">Kiểm tra điểm từng sinh viên trước khi duyệt. Sinh viên chỉ xem được điểm sau khi công bố.</p>
    </div>
</div>
@if(session('success'))<p class="admin-info-banner" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<p class="admin-info-banner" role="alert">{{ $errors->first() }}</p>@endif
<section class="semester-card">
    @if($sections->isEmpty())
        <p class="admin-info-banner">Không có bảng điểm chờ duyệt hoặc chờ công bố.</p>
    @else
        <form class="semester-toolbar" method="get" action="{{ route('admin.grades') }}">
            <label for="section">Lớp học phần</label>
            <select id="section" name="section" class="btn-admin-outline">
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" @selected($selected?->id === $section->id)>{{ $section->section_code }} · {{ $section->course->course_name }} · {{ $section->grade_status }}</option>
                @endforeach
            </select>
            <button class="btn-admin-outline">Xem bảng điểm</button>
        </form>
    @endif
    @if($selected)
        <div class="admin-info-banner">{{ $selected->section_code }} · {{ $selected->semester->semester_code }} · {{ $selected->lecturer?->fullname }} · {{ $grades->count() }} sinh viên · {{ $selected->grade_status }}</div>
        <div style="overflow-x:auto">
            <table class="semester-table">
                <thead><tr><th>Mã SV</th><th>Họ tên</th><th>Chuyên cần</th><th>Giữa kỳ</th><th>Cuối kỳ</th><th>Tổng kết</th><th>Điểm chữ</th></tr></thead>
                <tbody>
                @foreach($grades as $grade)
                    <tr><td>{{ $grade->student->student_code }}</td><td>{{ $grade->student->fullname }}</td>
                        <td>{{ $grade->attendance_score }}</td><td>{{ $grade->midterm_score }}</td><td>{{ $grade->final_exam_score }}</td>
                        <td>{{ $grade->final_score }}</td><td>{{ $grade->letter_grade }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <form class="semester-toolbar" method="post" action="{{ route('admin.grades.store', $selected) }}">
            @csrf
            <input type="hidden" name="version" value="{{ $version }}">
            @if($selected->grade_status === 'Chờ duyệt')
                <button class="btn-admin-primary" name="action" value="approve" data-confirm="Phê duyệt bảng điểm lớp {{ $selected->section_code }}?">Phê duyệt</button>
                <label>Lý do trả lại <input type="text" maxlength="240" name="reason" value="{{ old('reason') }}"></label>
                <button class="btn-admin-outline" name="action" value="reject">Trả lại giảng viên</button>
            @else
                <button class="btn-admin-primary" name="action" value="publish" data-confirm="Công bố và khóa điểm lớp {{ $selected->section_code }}?">Công bố và khóa điểm</button>
            @endif
        </form>
    @endif
</section>
@endsection
