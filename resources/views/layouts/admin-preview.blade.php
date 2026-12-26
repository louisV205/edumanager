<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · EduManager</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin-preview.css') }}?v={{ filemtime(public_path('css/admin-preview.css')) }}">
    @stack('styles')
    @if (request()->routeIs('admin.thongbao'))
        <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @endif
    <script src="{{ asset('js/admin-preview.js') }}?v={{ filemtime(public_path('js/admin-preview.js')) }}" defer
            data-errors="{{ json_encode($errors->getMessages() + $errors->contact->getMessages()) }}"></script>
</head>
<body>
@php
    $adminName = request()->user()->name;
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
        'duyet-diem'=>['Duyệt bảng điểm','Kiểm tra, trả lại hoặc công bố điểm theo lớp học phần.'],
        'lich-hoc'=>['Quản lý lịch học','Xếp lịch, nghỉ lễ và xử lý yêu cầu của giảng viên.'],
        'nguyen-vong'=>['Lớp nguyện vọng','Xét nguyện vọng học lại, học cải thiện.'],
        'dashboard' => ['Quản trị đào tạo', 'Theo dõi danh mục và công việc của Phòng Đào tạo.'],
        'nguoi-dung' => ['Quản lý người dùng', 'Tìm tài khoản, kiểm tra vai trò và theo dõi trạng thái truy cập.'],
        'ho-so' => ['Hồ sơ sinh viên và giảng viên', 'Tra cứu thông tin định danh, đơn vị và liên hệ.'],
        'mon-hoc' => ['Danh mục môn học', 'Quản lý mã môn, số tín chỉ và trạng thái sử dụng.'],
        'hoc-ky' => ['Danh mục học kỳ', 'Quản lý mã, thời gian và trạng thái của từng học kỳ.'],
        'lop-hoc-phan' => ['Quản lý lớp học phần', 'Theo dõi môn, học kỳ, giảng viên, lịch/phòng, sĩ số và trạng thái lớp.'],
        'dot-dang-ky' => ['Quản lý đợt đăng ký', 'Cấu hình thời gian và theo dõi trạng thái từng đợt.'],
        'thong-bao' => ['Quản lý thông báo', 'Soạn nội dung, chọn phạm vi người nhận và theo dõi ngày đăng.'],
        'tai-khoan' => ['Hồ sơ quản trị viên', 'Quản lý thông tin tài khoản và bảo mật đăng nhập Phòng Đào tạo.'],
    ];
@endphp
<header class="topbar">
    <a class="brand" href="{{ route('admin.preview.dashboard') }}"><span class="brand-mark">E</span> EduManager</a>
    <div class="top-actions">
        @if (in_array($screen,['lich-hoc','nguyen-vong','hoc-phi']))
            @include('portal.hoc-ky')
        @elseif ($screen === 'dashboard')
            <form method="GET" action="{{ route('admin.preview.dashboard') }}">
                <select class="term-select" name="semester_id" aria-label="Học kỳ đang xem" onchange="this.form.submit()" @disabled(!$semesters)>
                    @forelse ($semesters as $option)
                        <option value="{{ $option['id'] }}" @selected(($semester['id'] ?? null) === $option['id'])>{{ $option['label'] }}</option>
                    @empty
                        <option>Chưa có học kỳ</option>
                    @endforelse
                </select>
            </form>
        @endif
        <button class="icon-button" type="button" aria-label="Trợ giúp" data-open="help">?</button>
        <a class="icon-button" href="{{ route('admin.thongbao') }}" aria-label="Thông báo">◉</a>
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
            <a href="{{ route('admin.grades') }}" @class(['active' => request()->routeIs('admin.grades')])><span class="nav-icon">✓</span>Duyệt bảng điểm</a>
            <a href="{{ route('admin.thongbao') }}" @class(['active' => request()->is('admin/thong-bao*')])>
                <span class="nav-icon" aria-hidden="true">◉</span>Thông báo
            </a>
            <a href="{{ route('admin.lichhoc') }}" @class(['active'=>$screen==='lich-hoc'])><span class="nav-icon">▥</span>Quản lý lịch học</a>
            <a href="{{ route('admin.nguyenvong') }}" @class(['active'=>$screen==='nguyen-vong'])><span class="nav-icon">◇</span>Lớp nguyện vọng</a>
            <a href="{{ route('admin.hocphi') }}" @class(['active' => request()->routeIs('admin.hocphi')])><span class="nav-icon">₫</span>Quản lý học phí</a>
        </nav>
        <div class="sidebar-note"><strong>{{ $sidebar[$screen][0] ?? 'Học phí' }}</strong><p>{{ $sidebar[$screen][1] ?? 'Quản lý đơn giá và đối soát giao dịch.' }}</p></div>
    </aside>
    <main>
        @if(in_array($screen,['lich-hoc','nguyen-vong']))
            @if(session('success'))<p class="lc-alert" role="status">{{ session('success') }}</p>@endif
            @if($errors->any())<p class="lc-alert bad" role="alert">{{ $errors->first() }}</p>@endif
        @endif
        @yield('content')
        @if (request()->routeIs('admin.hocphi', 'admin.thongbao', 'admin.grades'))
            @include('portal.confirm')
        @endif
        @if (!in_array($screen, ['dashboard', 'nguoi-dung', 'ho-so', 'mon-hoc', 'dot-dang-ky', 'hoc-ky', 'lop-hoc-phan', 'thong-bao', 'tai-khoan', 'hoc-phi', 'lich-hoc', 'nguyen-vong', 'duyet-diem'], true))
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
    <form method="dialog" class="dialog-footer">
        <a href="{{ route('admin.hoso') }}" class="primary-button">Hồ sơ và đổi mật khẩu</a>
        <button class="secondary-button">Đóng</button>
    </form>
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
