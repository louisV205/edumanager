@extends('layouts.admin-preview')

@section('title', 'Tổng quan')

@section('content')
    @php
        $tasks = [
            ['Rà soát trạng thái tài khoản', 'Kiểm tra vai trò và quyền truy cập của người dùng', 'nguoi-dung', 'Xem tài khoản'],
            ['Kiểm tra danh mục môn học', 'Kiểm tra thông tin và số tín chỉ', 'mon-hoc', 'Xem môn học'],
            ['Chuẩn bị đợt đăng ký học phần', 'Kiểm tra thời gian mở và đóng cổng', 'dot-dang-ky', 'Cấu hình'],
        ];
        $periodFilters = $semester ? ['semester_id' => $semester['id']] : [];
        $registrationLabel = $registration['accepting'] ? 'Đang nhận đăng ký'
            : ($registration['gate_open'] ? 'Chưa có đợt đang nhận' : 'Đã đóng cổng');
    @endphp
    <div class="breadcrumb">Phòng Đào tạo / <b>Tổng quan</b></div>
    <section class="page-heading">
        <div><h1>Tổng quan</h1><p class="subtitle">Theo dõi danh mục đào tạo và các công việc cần xử lý.</p></div>
        <div class="heading-actions">
            <a class="secondary-button" href="{{ route('admin.preview.mon-hoc', ['them' => 1]) }}">＋ Thêm môn học</a>
            <a class="primary-button" href="{{ route('admin.preview.dot-dang-ky', ['them' => 1] + $periodFilters) }}">＋ Tạo đợt mới</a>
        </div>
    </section>
    <button class="term-banner" type="button" data-open="term-dialog">
        <span class="term-info"><span class="term-icon" aria-hidden="true">◷</span><span>
            <span class="term-title">{{ $semester['label'] ?? 'Chưa có học kỳ' }}</span>
            <span class="term-caption">{{ $semester['display_range'] ?? 'Chưa có lịch học kỳ' }}</span>
        </span></span>
        <span class="term-state">{{ $semester['status'] ?? 'Chưa có dữ liệu' }}</span>
    </button>
    <section class="kpi-grid" aria-label="Số liệu đào tạo">
        @foreach ([
            ['Tài khoản đang hoạt động', '♙', 'nguoi-dung', 'Sinh viên, giảng viên và quản trị viên'],
            ['Hồ sơ sinh viên', '▣', 'ho-so', 'Hồ sơ đang được quản lý'],
            ['Môn học', '▤', 'mon-hoc', 'Danh mục môn học hiện có'],
            ['Đợt đăng ký', '◫', 'dot-dang-ky', 'Các đợt trong học kỳ đang xem'],
        ] as [$label, $icon, $key, $caption])
            <a class="kpi-card" href="{{ route('admin.preview.'.$key, $key === 'ho-so' ? ['loai' => 'sinh-vien'] : ($key === 'nguoi-dung' ? ['trang_thai' => 'hoat-dong'] : ($key === 'dot-dang-ky' ? $periodFilters : []))) }}">
                <span class="kpi-top"><span class="kpi-label">{{ $label }}</span><span class="kpi-icon" aria-hidden="true">{{ $icon }}</span></span>
                <span class="kpi-value">{{ $counts[$key] }}</span><span class="kpi-foot">{{ $caption }}</span>
            </a>
        @endforeach
    </section>
    <section class="content-columns">
        <div class="panel main-column">
            <div class="panel-heading">
                <div><h2 class="panel-title">Công việc cần xử lý</h2><div class="panel-caption">Ưu tiên các mục liên quan đến học kỳ hiện tại</div></div>
                <button class="text-link" type="button" data-open="task-dialog">Xem tất cả →</button>
            </div>
            <div class="task-list">
                @foreach ($tasks as [$task, $description, $route, $action])
                    <div class="task-row">
                        <span @class(['task-marker', 'blue' => $loop->iteration === 2, 'teal' => $loop->last])></span>
                        <div class="task-content"><div class="task-title">{{ $task }}</div><div class="task-meta">{{ $description }}</div></div>
                        <a class="task-action" href="{{ route('admin.preview.'.$route, $route === 'dot-dang-ky' ? $periodFilters : []) }}">{{ $action }}</a>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="panel side-column">
            <div class="panel-heading"><div><h2 class="panel-title">Tình hình học vụ</h2><div class="panel-caption">Trạng thái theo học kỳ đang xem</div></div></div>
            <div class="status-list">
                <div class="status-row"><span class="status-name">Học kỳ</span><span class="badge pending">{{ $semester['status'] ?? 'Chưa có học kỳ' }}</span></div>
                <div class="status-row"><span class="status-name">Đợt đăng ký</span><span @class(['badge', 'open' => $registration['accepting'], 'pending' => !$registration['accepting']])>{{ $registrationLabel }}</span></div>
                <div class="status-row"><span class="status-name">Môn học</span><span class="status-value">{{ $counts['mon-hoc'] }} môn</span></div>
                <div class="status-row"><span class="status-name">Hồ sơ sinh viên</span><span class="status-value">{{ $counts['ho-so'] }} hồ sơ</span></div>
            </div>
            <div class="quick-links">
                <a class="quick-link" href="{{ route('admin.preview.nguoi-dung') }}">Người dùng</a>
                <a class="quick-link" href="{{ route('admin.preview.mon-hoc') }}">Môn học</a>
                <a class="quick-link" href="{{ route('admin.preview.dot-dang-ky', $periodFilters) }}">Đợt đăng ký</a>
            </div>
        </div>
    </section>
    <section class="activity-panel">
        <div class="panel-heading">
            <div><h2 class="panel-title">Hoạt động gần đây</h2><div class="panel-caption">Các thay đổi mới nhất trên hệ thống</div></div>
            <button class="text-link" type="button" data-open="activity-dialog">Nhật ký hoạt động →</button>
        </div>
        <div class="table-wrap">
            <table class="activity-table">
                <thead><tr><th scope="col">Hoạt động</th><th scope="col">Đối tượng</th><th scope="col">Người thực hiện</th><th scope="col">Thời gian</th><th scope="col">Trạng thái</th></tr></thead>
                <tbody>
                    @forelse (array_slice($activity, 0, 3) as $entry)
                        <tr>
                            <td><button class="text-link activity-name" type="button" data-open="activity-dialog">{{ $entry['label'] }}</button><small class="cell-detail">{{ $entry['category'] }}</small></td>
                            <td>{{ $entry['subject'] }}</td><td>{{ $entry['admin_name'] }}</td><td class="activity-time">{{ $entry['display_time'] }}</td><td><span class="role-badge">Hoàn tất</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Chưa có hoạt động được ghi nhận.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <dialog id="task-dialog" class="preview-dialog" aria-labelledby="task-title">
        <h2 id="task-title">Công việc cần xử lý</h2>
        <div class="dialog-actions">
            @foreach ($tasks as [$task, $description, $route])
                <a class="secondary-button" href="{{ route('admin.preview.'.$route, $route === 'dot-dang-ky' ? $periodFilters : []) }}">{{ $task }} →</a>
            @endforeach
        </div>
        <form method="dialog" class="dialog-footer"><button class="primary-button">Đóng</button></form>
    </dialog>
    <dialog id="activity-dialog" class="preview-dialog" aria-labelledby="activity-title">
        <h2 id="activity-title">Nhật ký hoạt động</h2>
        <ul class="activity-records">
            @forelse ($activity as $entry)
                <li><strong>{{ $entry['label'] }} · {{ $entry['admin_name'] }}</strong><span>{{ $entry['subject'] }} · {{ $entry['display_time'] }}</span></li>
            @empty
                <li>Chưa có hoạt động được ghi nhận.</li>
            @endforelse
        </ul>
        <form method="dialog" class="dialog-footer"><button class="primary-button">Đóng</button></form>
    </dialog>
    <dialog id="term-dialog" class="preview-dialog" aria-labelledby="term-title">
        <h2 id="term-title">Chọn học kỳ đang xem</h2>
        @if ($semesters)
            <form method="GET" action="{{ route('admin.preview.dashboard') }}">
                <label class="term-choice">Học kỳ
                    <select class="term-select" name="semester_id">
                        @foreach ($semesters as $option)
                            <option value="{{ $option['id'] }}" @selected(($semester['id'] ?? null) === $option['id'])>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="dialog-footer"><button class="primary-button">Xong</button></div>
            </form>
        @else
            <p>Chưa có học kỳ.</p>
            <form method="dialog" class="dialog-footer"><button class="primary-button">Đóng</button></form>
        @endif
    </dialog>
@endsection
