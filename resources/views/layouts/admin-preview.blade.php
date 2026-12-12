<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · EduManager</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin-preview.css') }}">
    @stack('styles')
    <script src="{{ asset('js/admin-preview.js') }}" defer></script>
</head>
<body>
@php
    $adminName = request()->user()?->name ?? session('user_name', 'Trần Thu Hà');
    $adminInitials = collect(preg_split('/\s+/', trim($adminName)))->take(-2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
    $navigation = [
        'dashboard' => ['⌂', 'Dashboard'],
        'nguoi-dung' => ['♙', 'Quản lý Người dùng'],
        'ho-so' => ['▣', 'Hồ sơ'],
        'mon-hoc' => ['▤', 'Chương trình & Môn học'],
        'dot-dang-ky' => ['◫', 'Đợt đăng ký tín chỉ'],
    ];
    $sidebar = [
        'dashboard' => ['Quản trị đào tạo', 'Theo dõi danh mục và công việc của Phòng Đào tạo.'],
        'nguoi-dung' => ['Quản lý người dùng', 'Tìm tài khoản, kiểm tra vai trò và theo dõi trạng thái truy cập.'],
        'ho-so' => ['Hồ sơ sinh viên và giảng viên', 'Tra cứu thông tin định danh, đơn vị và liên hệ.'],
        'mon-hoc' => ['Danh mục môn học', 'Quản lý mã môn, số tín chỉ và trạng thái sử dụng.'],
        'hoc-ky' => ['Danh mục học kỳ', 'Quản lý mã, thời gian và trạng thái của từng học kỳ.'],
        'lop-hoc-phan' => ['Quản lý lớp học phần', 'Theo dõi môn, học kỳ, giảng viên, lịch/phòng, sĩ số và trạng thái lớp.'],
        'dot-dang-ky' => ['Quản lý đợt đăng ký', 'Cấu hình thời gian và theo dõi trạng thái từng đợt.'],
        'thong-bao' => ['Quản lý thông báo', 'Soạn nội dung, chọn phạm vi người nhận và theo dõi ngày đăng.'],
    ];
@endphp
<header class="topbar">
    <a class="brand" href="{{ route('admin.preview.dashboard') }}"><span class="brand-mark">E</span> EduManager</a>
    <div class="top-actions">
        @if ($screen === 'dashboard')
            <form method="GET" action="{{ route('admin.preview.dashboard') }}">
                <select class="term-select" name="semester_id" aria-label="Học kỳ đang xem" onchange="this.form.submit()" @disabled(!$semesters)>
                    @forelse ($semesters as $option)
                        <option value="{{ $option['id'] }}" @selected(($semester['id'] ?? null) === $option['id'])>{{ $option['label'] }}</option>
                    @empty
                        <option>Chưa có học kỳ</option>
                    @endforelse
                </select>
            </form>
        @else
            <select class="term-select" aria-label="Học kỳ đang xem" data-term>
                <option>Học kỳ 1 · 2026–2027</option>
                <option>Học kỳ 2 · 2026–2027</option>
                <option>Học kỳ 1 · 2025–2026</option>
            </select>
        @endif
        <button class="icon-button" type="button" aria-label="Trợ giúp" data-open="help">?</button>
        <button class="profile" type="button" data-open="profile">
            <span class="avatar">{{ $adminInitials }}</span>
            <span class="profile-name">{{ $adminName }}<span class="profile-id">Phòng Đào tạo · Quản trị viên</span></span>
        </button>
        <button class="secondary-button" type="button" data-open="leave">Đăng xuất</button>
    </div>
</header>
<div class="layout">
    <aside class="sidebar">
        <div class="side-label">Không gian quản trị</div>
        <nav class="nav" aria-label="Điều hướng quản trị">
            @foreach ($navigation as $key => [$icon, $label])
                <a href="{{ route('admin.preview.'.$key) }}" @class(['active' => $screen === $key]) @if ($screen === $key) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true">{{ $icon }}</span>{{ $label }}
                </a>
            @endforeach
            <a href="{{ route('admin.hocky') }}" @class(['active' => request()->is('admin/hoc-ky*')])>
                <span class="nav-icon" aria-hidden="true">◷</span>Học kỳ
            </a>
            <a href="{{ route('admin.lophocphan') }}" @class(['active' => request()->is('admin/lop-hoc-phan*')])>
                <span class="nav-icon" aria-hidden="true">▦</span>Lớp học phần
            </a>
            <a href="{{ route('admin.thongbao') }}" @class(['active' => request()->is('admin/thong-bao*')])>
                <span class="nav-icon" aria-hidden="true">◉</span>Thông báo
            </a>
        </nav>
        <div class="sidebar-note"><strong>{{ $sidebar[$screen][0] }}</strong><p>{{ $sidebar[$screen][1] }}</p></div>
    </aside>
    <main>
        @yield('content')
        @if (!in_array($screen, ['dashboard', 'nguoi-dung', 'ho-so', 'mon-hoc', 'dot-dang-ky', 'hoc-ky', 'lop-hoc-phan', 'thong-bao'], true))
            <p class="preview-note">Các khối và danh mục chưa nối API đang dùng dữ liệu mẫu.</p>
        @endif
    </main>
</div>
<dialog id="help" class="preview-dialog" aria-labelledby="help-title">
    <h2 id="help-title">Trợ giúp</h2>
    <p>Dùng menu để chuyển màn hoặc tìm kiếm và lọc dữ liệu trong từng danh mục.</p>
    <form method="dialog" class="dialog-footer"><button class="primary-button">Đóng</button></form>
</dialog>
<dialog id="profile" class="preview-dialog" aria-labelledby="profile-title">
    <h2 id="profile-title">Tài khoản quản trị</h2>
    <p>{{ $adminName }} · Phòng Đào tạo</p>
    <p>Vai trò: Quản trị viên</p>
    <form method="dialog" class="dialog-footer"><button class="primary-button">Đóng</button></form>
</dialog>
<dialog id="leave" class="preview-dialog" aria-labelledby="leave-title">
    <h2 id="leave-title">Đăng xuất khỏi tài khoản?</h2>
    <p>Bạn sẽ quay về trang đăng nhập của EduManager.</p>
    <form method="POST" action="{{ route('logout') }}" class="dialog-footer">
        @csrf
        <button type="button" class="secondary-button" data-close>Ở lại</button><button class="primary-button">Xác nhận</button>
    </form>
</dialog>
@stack('scripts')
</body>
</html>
